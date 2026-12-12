# Esempio: codici ATECO in Symfony con Doctrine

Integrazione di `snipershady/istat-rest-api` in un'applicazione **Symfony 8.2** con **Doctrine ORM**:
un controller che restituisce tutti i codici ATECO, un'entity per salvarli sul database, un servizio
di import e un comando console.

Il codice qui sotto è stato eseguito in un progetto Symfony 8.2.1 con Doctrine ORM 3.8, DBAL 4.6 e
DoctrineBundle 3.4 su PHP 8.5, importando i dati reali da ISTAT:
- `doctrine:schema:validate` è verde;
- PHPStan (livello 8 con `phpstan/phpstan-doctrine`) non segnala errori;
- l'import ha caricato **1.916 codici** (21 sezioni, 88 divisioni, 272 gruppi, 615 classi, 920 categorie)
  in circa 6 secondi.

> **ATECO 2007 o 2025?** Il servizio SDMX ISTAT pubblica solo la classificazione **ATECO 2007**
> (`CL_ATECO_2007`). Verificato a dicembre 2026 sull'elenco completo delle 584 codelist ISTAT:
> `CL_ATECO_2025` non esiste (HTTP 404) e non ci sono altre codelist ATECO 2025.

## Indice

1. [Installazione](#1-installazione)
2. [Configurazione del client ISTAT](#2-configurazione-del-client-istat)
3. [Entity `AtecoCode`](#3-entity-atecocode)
4. [Repository](#4-repository)
5. [Servizio di import](#5-servizio-di-import)
6. [Controller](#6-controller)
7. [Comando console](#7-comando-console)
8. [Database e primo import](#8-database-e-primo-import)
9. [Esempi di risposta](#9-esempi-di-risposta)
10. [Note operative](#10-note-operative)

---

## 1. Installazione

```bash
composer require snipershady/istat-rest-api symfony/orm-pack symfony/http-client nyholm/psr7 symfony/clock
composer require --dev phpstan/phpstan phpstan/phpstan-doctrine   # facoltativo, per l'analisi statica
```

| Pacchetto | Perché |
|---|---|
| `snipershady/istat-rest-api` | client ISTAT SDMX |
| `symfony/orm-pack` | Doctrine ORM, DBAL, DoctrineBundle, migrazioni |
| `symfony/http-client` + `nyholm/psr7` | client HTTP PSR-18 / factory PSR-17 per la libreria |
| `symfony/clock` | `Psr\Clock\ClockInterface` iniettabile (data di aggiornamento) |
| `phpstan/phpstan-doctrine` | fa capire a PHPStan che Doctrine assegna `$id` |

## 2. Configurazione del client ISTAT

`config/packages/istat.yaml`:

```yaml
framework:
    http_client:
        scoped_clients:
            # Client dedicato a ISTAT: le risposte SDMX possono richiedere minuti.
            istat.http_client:
                base_uri: 'https://esploradati.istat.it'
                timeout: 600        # inattività massima tra due pacchetti (s)
                max_duration: 900   # durata massima della richiesta (s)

services:
    istat.psr18_client:
        class: Symfony\Component\HttpClient\Psr18Client
        arguments: ['@istat.http_client']

    # Rate limiter ISTAT (5 richieste/minuto per IP). È in memoria: vale per il processo corrente.
    Istatrestapi\Http\RateLimitedHttpClient:
        arguments: ['@istat.psr18_client']

    Istatrestapi\IstatClient:
        arguments:
            $httpClient: '@Istatrestapi\Http\RateLimitedHttpClient'
            # Psr18Client implementa anche RequestFactoryInterface (PSR-17)
            $requestFactory: '@istat.psr18_client'
```

- Il client dedicato ha un timeout lungo perché ISTAT può impiegare minuti; la codelist ATECO arriva in ~6 s.
- `RateLimitedHttpClient` rispetta il limite ISTAT di 5 richieste al minuto per IP, ma conta solo nel
  processo corrente: con PHP-FPM ogni richiesta web ha il suo contatore. Per questo il controller qui sotto
  legge da cache o dal database e interroga ISTAT solo in caso di cache vuota o durante l'import.

## 3. Entity `AtecoCode`

`src/Entity/AtecoCode.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AtecoCodeRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Istatrestapi\Classification\AtecoLevel;

/**
 * Codice della classificazione ATECO 2007 (codelist ISTAT CL_ATECO_2007).
 */
#[ORM\Entity(repositoryClass: AtecoCodeRepository::class)]
#[ORM\Table(name: 'ateco_code')]
#[ORM\UniqueConstraint(name: 'uniq_ateco_code', columns: ['code'])]
#[ORM\Index(name: 'idx_ateco_level', columns: ['level'])]
class AtecoCode
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Codice ISTAT senza punti: "A", "01", "011", "0111", "01110". */
    #[ORM\Column(length: 6)]
    private string $code;

    #[ORM\Column(length: 16, enumType: AtecoLevel::class)]
    private AtecoLevel $level;

    #[ORM\Column(length: 255)]
    private string $description;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_id', nullable: true)]
    private ?self $parent = null;

    /** @var Collection<int, self> */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'parent')]
    #[ORM\OrderBy(['sortOrder' => 'ASC'])]
    private Collection $children;

    /**
     * Sezione di appartenenza (A-U). Ricavabile risalendo "parent": è mantenuta come relazione
     * per filtrare per sezione con una sola join invece di risalire fino a quattro livelli.
     */
    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(name: 'section_id', nullable: true)]
    private ?self $section = null;

    /** Ordine di presentazione ISTAT (annotazione ORDER). */
    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private DateTimeImmutable $updatedAt;

    public function __construct(string $code, AtecoLevel $level, string $description, DateTimeImmutable $updatedAt)
    {
        $this->code = $code;
        $this->level = $level;
        $this->description = $description;
        $this->updatedAt = $updatedAt;
        $this->children = new ArrayCollection();
    }

    public function update(AtecoLevel $level, string $description, int $sortOrder, DateTimeImmutable $updatedAt): void
    {
        $this->level = $level;
        $this->description = $description;
        $this->sortOrder = $sortOrder;
        $this->updatedAt = $updatedAt;
    }

    public function setHierarchy(?self $parent, ?self $section): void
    {
        $this->parent = $parent;
        $this->section = $section;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * Notazione ufficiale con i punti ("01.11.0"): ricavata dal codice, non memorizzata.
     */
    public function getFormattedCode(): string
    {
        return AtecoLevel::format($this->code);
    }

    public function getLevel(): AtecoLevel
    {
        return $this->level;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    /**
     * @return Collection<int, self>
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function getSection(): ?self
    {
        return $this->section;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * @return array{id: ?int, code: string, formattedCode: string, level: string, section: ?string, description: string, parent: ?string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'formattedCode' => $this->getFormattedCode(),
            'level' => $this->level->value,
            'section' => $this->section?->getCode(),
            'description' => $this->description,
            'parent' => $this->parent?->getCode(),
        ];
    }
}
```

### Campi

| Campo | Colonna | Tipo | Esempio | Note |
|---|---|---|---|---|
| `id` | `id` | `INTEGER` PK autoincrement | `16` | chiave surrogata |
| `code` | `code` | `VARCHAR(6)` **UNIQUE** | `0111` | codice ISTAT senza punti (chiave naturale) |
| `level` | `level` | `VARCHAR(16)` | `class` | enum `AtecoLevel` della libreria: `section`, `division`, `group`, `class`, `category` |
| `description` | `description` | `VARCHAR(255)` | `coltivazione di cereali (...)` | descrizione italiana (max 203 caratteri nei dati reali) |
| `parent` | `parent_id` | FK → `ateco_code.id` | | `NULL` per le sezioni |
| `section` | `section_id` | FK → `ateco_code.id` | | sezione di appartenenza (per una sezione: sé stessa) |
| `children` | — | `OneToMany` | | ordinati per `sortOrder` |
| `sortOrder` | `sort_order` | `INTEGER` | `16` | ordine di presentazione ISTAT (annotazione `ORDER`) |
| `updatedAt` | `updated_at` | `DATETIME` | | ultimo import |
| `getFormattedCode()` | — | calcolato | `01.11` | notazione con i punti, ricavata dal codice e **non memorizzata** |

### Chiavi e normalizzazione

- **Chiave primaria surrogata** `id` (autoincrement), come genera `make:entity`. Il codice ATECO è la
  chiave naturale con vincolo **UNIQUE** (`uniq_ateco_code`), e le relazioni (`parent_id`, `section_id`,
  le FK delle tue tabelle) puntano a `id`.
- **1FN**: ogni colonna contiene un solo valore atomico e non ci sono gruppi ripetuti.
- **Nessun dato derivato dal codice**: la notazione con i punti (`01.11`) non è una colonna ma un metodo
  (`getFormattedCode()`), così non può andare fuori sincrono con `code`.
- **`section` è l'unica ridondanza voluta**: è ricavabile risalendo `parent`, ma è mantenuta come relazione
  per filtrare per sezione con una sola join invece di risalire fino a quattro livelli. È coerente perché la
  scrive solo l'import, dalla stessa gerarchia ISTAT.
- **Descrizione in italiano** perché il client usa `language: 'it'` (default) con l'API v1. Per avere anche
  l'inglese nella stessa risposta si può usare l'API v2 (`ClientConfig(apiVersion: ApiVersion::V2)` e
  `$code->nameIn('en')`); in v2 però l'ordine dei codici non segue l'annotazione `ORDER`, quindi l'esempio
  usa la v1. Per più lingue, in 1FN, serve una tabella `ateco_code_translation (ateco_code_id, locale, description)`.
- Le classi Doctrine **non sono `final`**, perché Doctrine genera proxy per il lazy loading.

SQL generato (SQLite):

```sql
CREATE TABLE ateco_code (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, code VARCHAR(6) NOT NULL, level VARCHAR(16) NOT NULL, description VARCHAR(255) NOT NULL, sort_order INTEGER NOT NULL, updated_at DATETIME NOT NULL, parent_id INTEGER DEFAULT NULL, section_id INTEGER DEFAULT NULL, CONSTRAINT FK_47056757727ACA70 FOREIGN KEY (parent_id) REFERENCES ateco_code (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_47056757D823E37A FOREIGN KEY (section_id) REFERENCES ateco_code (id) NOT DEFERRABLE INITIALLY IMMEDIATE);
CREATE INDEX idx_ateco_level ON ateco_code (level);
CREATE UNIQUE INDEX uniq_ateco_code ON ateco_code (code);
CREATE INDEX IDX_47056757727ACA70 ON ateco_code (parent_id);
CREATE INDEX IDX_47056757D823E37A ON ateco_code (section_id);
```

## 4. Repository

`src/Repository/AtecoCodeRepository.php`:

```php
<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\AtecoCode;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Istatrestapi\Classification\AtecoLevel;

/**
 * @extends ServiceEntityRepository<AtecoCode>
 */
class AtecoCodeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AtecoCode::class);
    }

    /**
     * @return list<AtecoCode>
     */
    public function search(?AtecoLevel $level = null, ?string $section = null, ?string $text = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->addSelect('s', 'p')
            ->leftJoin('a.section', 's')
            ->leftJoin('a.parent', 'p')
            ->orderBy('a.sortOrder', 'ASC');
        if (null !== $level) {
            $qb->andWhere('a.level = :level')->setParameter('level', $level);
        }

        if (null !== $section) {
            $qb->andWhere('s.code = :section')->setParameter('section', strtoupper($section));
        }

        if (null !== $text && '' !== trim($text)) {
            $qb->andWhere('LOWER(a.description) LIKE :text OR a.code LIKE :code')
                ->setParameter('text', '%'.mb_strtolower(trim($text)).'%')
                ->setParameter('code', str_replace('.', '', trim($text)).'%');
        }

        /** @var list<AtecoCode> */
        return $qb->getQuery()->getResult();
    }

    /**
     * Accetta il codice con o senza punti ("01.11" o "0111").
     */
    public function findOneByCode(string $code): ?AtecoCode
    {
        return $this->findOneBy(['code' => str_replace('.', '', trim($code))]);
    }

    /**
     * @return array<string, AtecoCode> per codice ATECO
     */
    public function findAllIndexedByCode(): array
    {
        /** @var array<string, AtecoCode> */
        return $this->createQueryBuilder('a', 'a.code')->getQuery()->getResult();
    }
}
```

## 5. Servizio di import

`src/Istat/AtecoImporter.php` scarica la codelist con **una sola richiesta** a ISTAT e la sincronizza
(inserisce i nuovi codici, aggiorna gli esistenti, cercandoli per codice). L'import gira in due passaggi:
prima crea tutte le entity, poi collega genitore e sezione.

```php
<?php

declare(strict_types=1);

namespace App\Istat;

use App\Entity\AtecoCode;
use App\Repository\AtecoCodeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Exception\IstatApiException;
use Istatrestapi\IstatClient;
use Psr\Clock\ClockInterface;

/**
 * Scarica la classificazione ATECO 2007 da ISTAT (1 richiesta) e la sincronizza sul database.
 */
final readonly class AtecoImporter
{
    public function __construct(
        private IstatClient $istat,
        private EntityManagerInterface $em,
        private AtecoCodeRepository $repository,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @return array{created: int, updated: int}
     *
     * @throws IstatApiException
     */
    public function import(): array
    {
        $ateco = $this->istat->ateco();
        $now = $this->clock->now();
        $existing = $this->repository->findAllIndexedByCode();
        $created = 0;
        $updated = 0;

        // 1° passaggio: crea/aggiorna i codici della classificazione (gli aggregati statistici
        // come "0010" TOTALE o "CK" non hanno un livello e vengono ignorati).
        $entities = [];
        foreach ($ateco->codelist->codes as $code) {
            $level = AtecoLevel::classify($code);
            if (null === $level) {
                continue;
            }

            $sortOrder = (int) ($code->annotation('ORDER')->text ?? 0);
            $entity = $existing[$code->id] ?? null;
            if (null === $entity) {
                $entity = new AtecoCode($code->id, $level, $code->name, $now);
                $this->em->persist($entity);
                ++$created;
            } else {
                ++$updated;
            }

            $entity->update($level, $code->name, $sortOrder, $now);
            $entities[$code->id] = $entity;
        }

        // 2° passaggio: collega genitore e sezione, ora che tutte le entità esistono.
        foreach ($ateco->codelist->codes as $code) {
            if (!isset($entities[$code->id])) {
                continue;
            }

            $section = $ateco->sectionOf($code->id);
            $entities[$code->id]->setHierarchy(
                null === $code->parentId ? null : ($entities[$code->parentId] ?? null),
                null === $section ? null : ($entities[$section->id] ?? null),
            );
        }

        $this->em->flush();

        return ['created' => $created, 'updated' => $updated];
    }
}
```

La codelist ISTAT contiene anche **aggregati statistici** che non fanno parte della classificazione
(es. `0010` "TOTALE", `CK`, `C-F-45-47-0017`). `AtecoLevel::classify()` restituisce `null` per questi
codici, che vengono quindi esclusi. Nei dati reali tutti i 1.916 codici importati hanno un genitore valido.

## 6. Controller

`src/Controller/AtecoController.php`:

```php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\AtecoCode;
use App\Istat\AtecoImporter;
use App\Repository\AtecoCodeRepository;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Exception\IstatApiException;
use Istatrestapi\IstatClient;
use Istatrestapi\Model\Code;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

#[Route('/api/ateco', name: 'ateco_')]
final class AtecoController extends AbstractController
{
    /**
     * Tutti i codici ATECO letti direttamente da ISTAT, con cache di 7 giorni
     * (ISTAT viene interrogato solo quando la cache è vuota).
     */
    #[Route('/istat', name: 'istat', methods: ['GET'])]
    public function fromIstat(IstatClient $istat, CacheInterface $cache): JsonResponse
    {
        try {
            $codes = $cache->get('istat.ateco2007', static function (ItemInterface $item) use ($istat): array {
                $item->expiresAfter(7 * 86400);

                return array_map(
                    static fn (Code $code): array => [
                        'code' => $code->id,
                        'formattedCode' => AtecoLevel::format($code->id),
                        'level' => AtecoLevel::classify($code)?->value,
                        'description' => $code->name,
                        'parent' => $code->parentId,
                    ],
                    $istat->ateco()->codelist->filter(static fn (Code $code): bool => null !== AtecoLevel::classify($code)),
                );
            });
        } catch (IstatApiException $e) {
            return $this->json(['error' => 'Servizio ISTAT non disponibile', 'detail' => $e->getMessage()], Response::HTTP_BAD_GATEWAY);
        }

        return $this->json($codes);
    }

    /**
     * Codici dal database, filtrabili: ?level=division&section=C&q=latte
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request, AtecoCodeRepository $repository): JsonResponse
    {
        $level = AtecoLevel::tryFrom($request->query->getString('level'));
        $section = $request->query->getString('section') ?: null;
        $text = $request->query->getString('q') ?: null;

        return $this->json(array_map(
            static fn (AtecoCode $code): array => $code->toArray(),
            $repository->search($level, $section, $text),
        ));
    }

    /**
     * Dettaglio con figli e percorso fino alla sezione: /api/ateco/01.11
     */
    #[Route('/{code}', name: 'show', requirements: ['code' => '[A-Ua-u]|[0-9.]{2,8}'], methods: ['GET'])]
    public function show(string $code, AtecoCodeRepository $repository): JsonResponse
    {
        $entity = $repository->findOneByCode($code) ?? throw new NotFoundHttpException(\sprintf('Codice ATECO "%s" inesistente', $code));

        $path = [];
        for ($parent = $entity->getParent(); null !== $parent; $parent = $parent->getParent()) {
            $path[] = $parent->toArray();
        }

        return $this->json([
            ...$entity->toArray(),
            'path' => array_reverse($path),
            'children' => array_map(static fn (AtecoCode $child): array => $child->toArray(), $entity->getChildren()->toArray()),
        ]);
    }

    /**
     * Sincronizza il database con ISTAT. Proteggere la rotta (es. #[IsGranted('ROLE_ADMIN')]).
     */
    #[Route('/import', name: 'import', methods: ['POST'])]
    public function import(AtecoImporter $importer): JsonResponse
    {
        try {
            return $this->json($importer->import());
        } catch (IstatApiException $e) {
            return $this->json(['error' => 'Servizio ISTAT non disponibile', 'detail' => $e->getMessage()], Response::HTTP_BAD_GATEWAY);
        }
    }
}
```

| Metodo | Rotta | Fonte | Descrizione |
|---|---|---|---|
| `GET` | `/api/ateco/istat` | ISTAT + cache 7 giorni | tutti i codici letti dal servizio (5,4 s la prima volta, 6 ms dalla cache) |
| `GET` | `/api/ateco` | database | elenco filtrabile: `?level=division`, `?section=C`, `?q=gelat` (descrizione o prefisso di codice) |
| `GET` | `/api/ateco/{code}` | database | dettaglio con percorso fino alla sezione e figli; accetta `01.11` o `0111` |
| `POST` | `/api/ateco/import` | ISTAT → database | sincronizzazione; **da proteggere** (es. `#[IsGranted('ROLE_ADMIN')]` con `symfony/security-bundle`) |

Le rotte usano il **codice ATECO**, non l'`id`: è l'identificativo che conoscono gli utenti e gli altri
sistemi, mentre `id` resta un dettaglio interno del database (è comunque incluso nelle risposte).
Se ISTAT non risponde, le rotte che lo interrogano restituiscono `502 Bad Gateway` con il messaggio
dell'eccezione `IstatApiException`.

## 7. Comando console

`src/Command/ImportAtecoCommand.php` (comando *invokable*, Symfony 7.3+):

```php
<?php

declare(strict_types=1);

namespace App\Command;

use App\Istat\AtecoImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:istat:import-ateco', description: 'Importa i codici ATECO 2007 da ISTAT')]
final readonly class ImportAtecoCommand
{
    public function __construct(
        private AtecoImporter $importer,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $result = $this->importer->import();
        $io->success(\sprintf('Codici ATECO: %d creati, %d aggiornati.', $result['created'], $result['updated']));

        return Command::SUCCESS;
    }
}
```

Pianificazione suggerita (cron o Symfony Scheduler), una volta al mese:

```cron
0 3 1 * * cd /var/www/app && php bin/console app:istat:import-ateco --no-debug
```

## 8. Database e primo import

```bash
php bin/console make:migration            # oppure doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:validate
php bin/console app:istat:import-ateco
```

Output reale:

```
 [OK] Codici ATECO: 1916 creati, 0 aggiornati.
```

Una seconda esecuzione aggiorna gli stessi record: `Codici ATECO: 0 creati, 1916 aggiornati.`

## 9. Esempi di risposta

`GET /api/ateco/01.11`:

```json
{
    "id": 4,
    "code": "0111",
    "formattedCode": "01.11",
    "level": "class",
    "section": "A",
    "description": "coltivazione di cereali (escluso il riso), legumi da granella e semi oleosi",
    "parent": "011",
    "path": [
        {
            "id": 1,
            "code": "A",
            "formattedCode": "A",
            "level": "section",
            "section": "A",
            "description": "agricoltura, silvicoltura e pesca",
            "parent": null
        },
        {
            "id": 2,
            "code": "01",
            "formattedCode": "01",
            "level": "division",
            "section": "A",
            "description": "coltivazioni agricole e produzione di prodotti animali, caccia e servizi connessi",
            "parent": "A"
        },
        {
            "id": 3,
            "code": "011",
            "formattedCode": "01.1",
            "level": "group",
            "section": "A",
            "description": "coltivazione di colture agricole non permanenti",
            "parent": "01"
        }
    ],
    "children": [
        {
            "id": 5,
            "code": "01111",
            "formattedCode": "01.11.1",
            "level": "category",
            "section": "A",
            "description": "coltivazione di cereali (escluso il riso)",
            "parent": "0111"
        },
        {
            "id": 8,
            "code": "01112",
            "formattedCode": "01.11.2",
            "level": "category",
            "section": "A",
            "description": "coltivazione di semi oleosi",
            "parent": "0111"
        },
        {
            "id": 12,
            "code": "01113",
            "formattedCode": "01.11.3",
            "level": "category",
            "section": "A",
            "description": "coltivazione di legumi da granella",
            "parent": "0111"
        },
        {
            "id": 16,
            "code": "01114",
            "formattedCode": "01.11.4",
            "level": "category",
            "section": "A",
            "description": "coltivazioni miste di cereali, legumi da granella e semi oleosi",
            "parent": "0111"
        }
    ]
}
```

`GET /api/ateco?section=A&level=division`:

```json
[
    {
        "id": 2,
        "code": "01",
        "formattedCode": "01",
        "level": "division",
        "section": "A",
        "description": "coltivazioni agricole e produzione di prodotti animali, caccia e servizi connessi",
        "parent": "A"
    },
    {
        "id": 9,
        "code": "02",
        "formattedCode": "02",
        "level": "division",
        "section": "A",
        "description": "silvicoltura ed utilizzo di aree forestali",
        "parent": "A"
    },
    {
        "id": 13,
        "code": "03",
        "formattedCode": "03",
        "level": "division",
        "section": "A",
        "description": "pesca e acquacoltura",
        "parent": "A"
    }
]
```

## 10. Note operative

- **Mai interrogare ISTAT a ogni richiesta web**: usa il database (`/api/ateco`) o la cache (`/api/ateco/istat`).
- **Rate limit**: l'import fa 1 richiesta; non lanciarlo in loop né da più processi contemporaneamente.
- **Uso da altre entity**: collega le tue tabelle all'`id` di `AtecoCode` (comportamento predefinito di Doctrine):

  ```php
  #[ORM\ManyToOne(targetEntity: AtecoCode::class)]
  #[ORM\JoinColumn(nullable: true)]
  private ?AtecoCode $ateco = null;
  ```

- **Validazione di un codice inserito dall'utente**: `$repository->findOneByCode('47.11')` restituisce
  `null` se il codice non esiste. Con `getLevel()` puoi imporre il livello richiesto, per esempio solo categorie.
- Per i dettagli della libreria vedi `README.md` e `AGENTS_ISTAT_REST_API.md`.
