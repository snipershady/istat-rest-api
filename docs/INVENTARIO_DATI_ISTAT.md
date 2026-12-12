# Inventario dei dati ISTAT accessibili via SDMX

Generato il 2026-12-12 da `https://esploradati.istat.it/SDMXWS/rest` (agenzia `IT1`, API v1) con `composer inventory`.

- **5081 dataflow** (insiemi di dati statistici) basati su 822 strutture dati (DSD)
- **584 codelist** (liste di codici)
- **32 schemi tematici**; 33 dataflow non sono classificati in alcun tema

Uso con la libreria: un dataflow si interroga con `$istat->dataflow('ID')` e `$istat->data(new DataQuery(...))`,
una codelist con `$istat->codelist('ID')`. Gli elenchi cambiano nel tempo: rigenera il file con `composer inventory`.

## Indice

1. [Riepilogo per tema](#riepilogo-per-tema)
2. [Codelist](#codelist)
3. [Dataflow per tema](#dataflow-per-tema)
4. [Dataflow non classificati](#dataflow-non-classificati)

## Riepilogo per tema

Un dataflow può comparire in più temi. Lo schema "Single Exit Point" (`SEP`) è il punto di pubblicazione unico
di ISTAT e ripete i dataflow degli altri temi.

| Tema | Schema | Dataflow | Sottotemi |
|---|---|---|---|
| Single Exit Point | `SEP` | 556 | 21 |
| Popolazione e famiglie | `POP` | 553 | 10 |
| Lavoro e retribuzioni | `Z0500LAB` | 534 | 2 |
| Censimento permanente delle Imprese | `Z1300ENT_CENS` | 364 | 14 |
| Imprese | `Z0900ENT` | 355 | 7 |
| Cultura, comunicazione, viaggi | `Z0830COM` | 315 | 11 |
| Conti nazionali | `DATAWAREHOUSE` | 300 | 13 |
| Salute e sanità | `Z0810HEA` | 231 | 6 |
| Condizioni economiche delle famiglie e disuguaglianze | `HOU` | 217 | 8 |
| Vita quotidiana e opinione dei cittadini | `Z0850DAI` | 188 | 10 |
| Pubblica Amministrazione | `Z1200PUB` | 161 | 8 |
| Prezzi | `Z0400PRI` | 148 | 12 |
| Istruzione e formazione | `Z0820EDU` | 141 | 7 |
| Censimento industria, istituzioni pubbliche e non profit 2011 | `Z1410IMP_CENS2011` | 141 | 5 |
| FOCUS | `ZZ_FOCUS` | 125 | 2 |
| Giustizia e sicurezza | `Z0840JUS` | 116 | 5 |
| Censimento permanente della popolazione e delle abitazioni | `Z1200CPA` | 116 | 15 |
| Agricoltura | `Z1000AGR` | 104 | 6 |
| Ambiente ed energia | `Z0920ENV` | 89 | 5 |
| Servizi | `Z0700SER` | 86 | 11 |
| Industria e Costruzioni | `Z0600IND` | 84 | 5 |
| Assistenza e previdenza | `Z0800SSW` | 64 | 4 |
| Censimento Agricoltura 2010 e censimenti precedenti | `Z1420AGR_CENS2010` | 52 | 3 |
| Censimento permanente delle Istituzioni Pubbliche | `Z1310PUB_INST_CENS` | 48 | 6 |
| Censimento popolazione e abitazioni 2011 | `Z1400POP_CENS2011` | 47 | 12 |
| Censimento Agricoltura 2020 | `Z1100AGR` | 35 | 2 |
| Censimento permanente delle Istituzioni Non Profit | `Z1320NOPRO_INST` | 26 | 6 |
| Pubbliche amministrazioni e istituzioni private | `Z0910PUB` | 21 | 5 |
| Caratteristiche del territorio | `Z0930TER` | 21 | 4 |
| SDDS Plus Indicators | `SDDS_PLUS_IT` | 11 | 5 |
| Statistiche del commercio estero | `Z0870COE` | 7 | 1 |
| Multiscopo Agricoltura 2024 | `Z1430AGR_MULTI` | 4 | 4 |

## Codelist

| ID | Nome | Versione |
|---|---|---|
| `CL_ABITAZ_PROBL` | Problemi nella abitazione | 1.0 |
| `CL_ABITAZ_TITGOD` | Titolo di godimento della abitazione | 1.0 |
| `CL_ACCESSOMUSEO` | Titolo di accesso | 1.0 |
| `CL_ADOTTAB` | Condizione di adottabilità | 1.0 |
| `CL_ADR_MERCI_PERIC` | Merci pericolose | 1.0 |
| `CL_AEROPORTI` | Aeroporti | 1.0 |
| `CL_AFFIDAMENTO` | AFFIDAMENTO | 1.0 |
| `CL_AGGREGATI_CLINICI` | Aggregati clinici di codice | 1.0 |
| `CL_AGRIC_NOTE` | Agricoltura - Note | 1.0 |
| `CL_AGRI_ATTPROD` | Attività agricola produttiva | 1.0 |
| `CL_AGRI_MADRE` | Prodotti e coltivazioni agricole | 1.0 |
| `CL_AGRI_MADRE_CENS` | Prodotti e coltivazioni agricole - Censimento | 1.0 |
| `CL_APERTURAMUSEO` | Periodo apertura | 1.0 |
| `CL_APPARECCHIO_SAN` | Tipo di apparecchiatura | 1.0 |
| `CL_ARCH_NOT` | Archivio notarile distrettuale | 1.0 |
| `CL_AREA` | Area | 1.0 |
| `CL_AREADIDATTICA` | Gruppo di corsi di laurea | 1.0 |
| `CL_AREAPA` | Area contrattuale | 1.0 |
| `CL_AREEAMB` | Dominio di protezione ambientale | 1.0 |
| `CL_AREEUTDOM` | Area di utenza | 1.0 |
| `CL_AREEUTENZA` | Area di utenza | 1.0 |
| `CL_ARRIVO_PARTENZA` | Arrivo-Partenza | 1.0 |
| `CL_ASSENSO` | Assenso | 1.0 |
| `CL_ASSICURPREV` | Tipo di assicurazione previdenziale | 1.0 |
| `CL_ASSISTENZA_NOTE` | Assistenza e previdenza - Note | 1.0 |
| `CL_ATECO2002` | Ateco 2002 | 1.0 |
| `CL_ATECOFIN2004` | ATECOFIN2004 | 1.0 |
| `CL_ATECO_2007` | Ateco 2007 | 1.0 |
| `CL_ATECO_2007_MERCE` | Merce Ateco 2007 | 1.0 |
| `CL_ATECO_2007_PRODCOM` | Prodcom Ateco 2007 | 1.0 |
| `CL_ATENEI` | Ateneo | 1.0 |
| `CL_ATTCONNESSE` | Attività remunerative connesse | 1.0 |
| `CL_ATTIVCULTURALE` | Tipo di attività | 1.0 |
| `CL_ATTIVEC_CSC` | Attività economica | 1.0 |
| `CL_AUTOCONSUMO` | Autoconsumo | 1.0 |
| `CL_AZ_FUNZIONE` | Funzione aziendale | 1.0 |
| `CL_A_TIPO_DATO_ENERG` | Tipo dato | 1.0 |
| `CL_BARRARCH` | Barriera architettonica | 1.0 |
| `CL_BASE_YEAR` | Anno base | 1.0 |
| `CL_BENEFICIARIO` | Beneficiario | 1.0 |
| `CL_BES_INDICATOR` | Indicatori BES | 1.1 |
| `CL_BES_INDICATOR_NOTE` | Nota indicatore | 1.0 |
| `CL_BES_UNIT_MEASURE` | Unità di misura | 1.0 |
| `CL_BRANCA_ATTIVITA` | Branca di attività | 1.0 |
| `CL_BRANCA_ATTIVITAREV2` | Branca di attività_NACE Rev2 | 1.0 |
| `CL_CARATT_OCC` | Carattere occupazione | 1.0 |
| `CL_CARPROF_RAPLAV` | Caratteristiche professionali | 1.0 |
| `CL_CATEGMUSEO` | Categoria del museo | 1.0 |
| `CL_CATEGMUSEO1` | Categoria del museo | 1.0 |
| `CL_CATEGVEICOLI` | Categoria dei veicoli | 1.0 |
| `CL_CAUSA_EMISSIONI` | Causa | 1.0 |
| `CL_CAUSEMORTE_SL` | Cause di morte - European Short List | 1.0 |
| `CL_CENSAGR_NOTE` | Censimento agricoltura - Note | 1.0 |
| `CL_CENSIMPNOPUB_NOTE` | Censimento imprese, istituzioni pubbliche e non profit - note | 1.0 |
| `CL_CENSPOP_NOTE` | Note | 1.0 |
| `CL_CEP` | Classificazione delle finalità ambientali | 1.0 |
| `CL_CESCAU` | Causa della cessazione | 1.0 |
| `CL_CFI_INDICATORS` | Indicatore composito di fragilità comunale | 1.0 |
| `CL_CFI_INDICATOR_NOTE` | Indicatore composito di fragilità - note | 1.0 |
| `CL_CIG` | Cassa integrazione guadagni | 1.0 |
| `CL_CIRCOSTANZE_MORTE` | Circostanze morte | 1.0 |
| `CL_CIRCUITOMUSEO` | Circuito museale | 1.0 |
| `CL_CITTADINANZA` | Cittadinanza | 1.0 |
| `CL_CITTADMAD` | Cittadinanza della madre | 1.0 |
| `CL_CLAEDITORE` | Tipo di editore | 1.0 |
| `CL_CLAIMPORTO12` | Classe di importi | 1.0 |
| `CL_CLAPREZZI` | Prezzo | 1.0 |
| `CL_CLAREDDITO6` | Classe di reddito | 1.0 |
| `CL_CLASETA21` | Classe di età | 1.0 |
| `CL_CLASETA28` | Classe di età | 1.0 |
| `CL_CLASETA5` | Classe di età | 1.0 |
| `CL_CLASSE_SAU` | Classe di SAU | 1.0 |
| `CL_CLASSE_SOCIALE` | Classe sociale | 1.0 |
| `CL_CLATIRATURA` | Copie stampate | 1.0 |
| `CL_CLLVT` | Classe di lavoratori | 1.0 |
| `CL_CL_IMPORTO1` | Classe di importo | 1.0 |
| `CL_COEWEB_ATECO_2007_MERCE` | Merce Ateco 2007 | 1.0 |
| `CL_COEWEB_BASE_YEAR` | Anno base | 1.0 |
| `CL_COEWEB_CORREZ_NC8` | Correzione | 1.0 |
| `CL_COEWEB_CPA_ATECO2007_COE` | CPA | 1.0 |
| `CL_COEWEB_GEONOM` | Geonomenclatura | 1.0 |
| `CL_COEWEB_GEONOM_COE_CODE_NOTE` | Codice Coeweb numerico di paese | 1.0 |
| `CL_COEWEB_GEONOM_OLD_DESC_NOTE` | Geonomenclatura vecchia descrizione | 1.0 |
| `CL_COEWEB_ITTER107` | Territorio | 1.0 |
| `CL_COEWEB_ITTER107_NC8` | Territorio | 1.0 |
| `CL_COEWEB_ITTER107_SITC_CTCI` | Territorio | 1.0 |
| `CL_COEWEB_NC8` | Nomenclatura combinata (NC8) | 1.0 |
| `CL_COEWEB_NC8_OLD_DESC_NOTE` | Nomenclatura combinata vecchie descrizioni | 1.0 |
| `CL_COEWEB_NOTE` | Note | 1.0 |
| `CL_COEWEB_TIPO_DATO12_NC8VQ` | Tipo dato | 1.0 |
| `CL_COEWEB_TIPO_DATO_COEIMPEX` | Tipo dato | 1.0 |
| `CL_COEWEB_UNIT_MEASURE` | UnitÃ  di misura | 1.0 |
| `CL_COEWEB_UNIT_MULT` | Unit multiplier | 1.0 |
| `CL_COICOP` | COICOP | 1.0 |
| `CL_COICOP_2015` | Coicop 2015 | 1.0 |
| `CL_COICOP_2018` | Coicop 2018 | 1.0 |
| `CL_COICOP_CEF1` | COICOP | 1.0 |
| `CL_COICOP_CEF2` | COICOP | 1.0 |
| `CL_COICOP_CEF3` | COICOP_CEF | 1.0 |
| `CL_COICOP_DCCN` | COICOP | 1.0 |
| `CL_COICOP_DICH` | COICOP_DICH | 1.0 |
| `CL_COICOP_EUSILC1` | COICOP | 1.0 |
| `CL_COICOP_EUSILC2` | COICOP | 1.0 |
| `CL_COICOP_EUSILC3` | COICOP | 1.0 |
| `CL_COICOP_EUSILC4` | COICOP | 1.0 |
| `CL_COICOP_EUSILC5` | Voci di spesa | 1.0 |
| `CL_COICOP_NIC` | COICOP NIC | 1.0 |
| `CL_COLTIV_CONDUZ` | Forma conduzione | 1.0 |
| `CL_COMPAGNIA` | Persone presenti | 1.0 |
| `CL_COMPARAZ` | Comparazione | 1.0 |
| `CL_COMPARAZ_SEX` | Stato coniugale della coppia | 1.0 |
| `CL_COMPARAZ_ST_CIV` | Stato coniugale della coppia | 1.0 |
| `CL_COMPARTO_PA` | Comparto pubblica amministrazione | 1.0 |
| `CL_COMPARTO_UNIV` | Comparto | 1.0 |
| `CL_COMPL` | Complicazione | 1.0 |
| `CL_CONDIZIONE_DICH` | Condizione dichiarata | 1.0 |
| `CL_CONDIZIONE_DICH2` | Condizione dichiarata | 1.0 |
| `CL_CONDIZIONE_DICH3` | Condizione dichiarata | 1.0 |
| `CL_CONDIZIONE_DICH4` | Condizione dichiarata | 1.0 |
| `CL_CONDIZIONE_PROF` | Condizione professionale | 1.0 |
| `CL_CONDIZIONE_PROF_EU` | Condizione professionale europea | 1.0 |
| `CL_CONDLAV_CO` | Condizione lavorativa della coppia | 1.0 |
| `CL_CONDLAV_LONG` | Condizione lavorativa longitudinale | 1.0 |
| `CL_CONDLAV_PA` | Condizione lavorativa dei genitori | 1.0 |
| `CL_CONDUZIONE` | Conduzione | 1.0 |
| `CL_CONIUGI` | Coniugi | 1.0 |
| `CL_CONSEG_OSTACOLI` | Conseguenze e ostacoli | 1.0 |
| `CL_CONTAB_NOTE` | Contabilità nazionale - Note | 1.0 |
| `CL_CONTRATTO` | Tipologia di contratto | 1.0 |
| `CL_COPPIA` | Couple | 1.0 |
| `CL_CORREZ` | Correzione | 1.0 |
| `CL_CORSO_LAUREA` | Corso di laurea | 1.0 |
| `CL_COSTO_GRUPCATEG` | Gruppo e categoria di costo | 1.0 |
| `CL_CP2011` | Professioni | 1.0 |
| `CL_CPA_ATECO2007_COE_OLD_DESCR` | CPA Ateco 2007 vecchia descrizione | 1.0 |
| `CL_CROPS_EUCODE` | Codice Eurostat delle coltivazioni | 1.0 |
| `CL_CULTCOMVO_NOTE` | Cultura, comunicazione, viaggi - note | 1.0 |
| `CL_CU_ATECO2002_EUK` | ATECO2002_Euklems | 1.0 |
| `CL_CU_ATECO_2007_EXC` | ATECO_2007_Excelsior | 1.0 |
| `CL_CU_CLLVT` | Classe di lavoratori | 1.0 |
| `CL_CU_COMPETENZA` | Competenza | 1.0 |
| `CL_CU_ETA1` | Classe di età | 1.0 |
| `CL_CU_ISO` | Classificazione geopolitica | 1.0 |
| `CL_CU_LIVELLO_GIUDIZIO` | Assessment | 1.0 |
| `CL_CU_ORDINESCOL` | Ordine scolastico | 1.0 |
| `CL_CU_ORD_LIVELLO` | Ordine di livello | 1.0 |
| `CL_CU_SALARIO` | Salario | 1.0 |
| `CL_CU_SEXISTAT1` | Sesso | 1.0 |
| `CL_CU_TITOLO_STUDIO` | Titolo di studio | 1.0 |
| `CL_DAILYLIFE_NOTE` | Vita quotidiana e opinione dei cittadini - Note | 1.0 |
| `CL_DCCN_COICOP2018_COFOG` | Funzione di spesa | 1.0 |
| `CL_DCCN_COICOP_COFOG` | Funzione di spesa | 1.0 |
| `CL_DECISIONE` | Tipo di decisione | 1.0 |
| `CL_DENUNCIA` | Denuncia | 1.0 |
| `CL_DESTINAZIONE` | Luogo di destinazione | 1.0 |
| `CL_DESTINAZIONEUVA` | Destinazione uva da vino | 1.0 |
| `CL_DEST_SERVIZIO` | Destinatari del servizio | 1.0 |
| `CL_DIMENSIONE_IMPRESA` | Dimensione impresa | 1.0 |
| `CL_DISAGIO` | Tipologia di disagio | 1.0 |
| `CL_DISCRIMINATION` | Discrimination | 1.0 |
| `CL_DISPONIBILITA` | Disponibilità | 1.0 |
| `CL_DOCENTE_QUALIF` | Qualifica docente | 1.0 |
| `CL_DOTAZIONI` | Dotazione | 1.0 |
| `CL_DS_NOTE` | Code list nota a livello di dataset | 1.0 |
| `CL_DURATA` | Durata | 1.0 |
| `CL_ECOICOP_2` | CL_ECOICOP_2 | 1.0 |
| `CL_EDIFICI` | Edifici | 1.0 |
| `CL_EDUCTRA_NOTE` | Istruzione e formazione - Note | 1.0 |
| `CL_ELEMENTI_CHIMICI` | Elementi chimici | 1.0 |
| `CL_ENTERPRISE_FEATURES` | Caratteristiche dell'impresa | 1.0 |
| `CL_ENTERP_NOTE` | Imprese - Note | 1.0 |
| `CL_ENV_ENERG_NOTE` | Ambiente ed energia - Note | 1.0 |
| `CL_ESAURIMENTO` | ESAURIMENTO | 1.0 |
| `CL_ESITO` | Esito | 1.0 |
| `CL_ETA1` | Classe di età | 1.0 |
| `CL_FACOLTA` | Facoltà | 1.0 |
| `CL_FAMIGLIA` | household | 1.0 |
| `CL_FAM_TARGET` | Famiglie target | 1.0 |
| `CL_FASCIA_CONVENZ` | Fascia convenzionale | 1.0 |
| `CL_FASECONTO` | Fase conto economico | 1.0 |
| `CL_FASENTSPE` | Fase spesa | 1.0 |
| `CL_FERTILIZZANTI` | FERTILIZZANTI | 1.0 |
| `CL_FIGPROFES` | Figura professionale per l'integrazione | 1.0 |
| `CL_FILIAZIONE` | Filiazione | 1.0 |
| `CL_FINANZIAMENTO` | Finanziamento | 1.0 |
| `CL_FITO_PRINCIPI_ATTIVI` | Prodotti fitosanitari e principi attivi | 1.0 |
| `CL_FLAG` | Flag | 1.0 |
| `CL_FLUSSI_ENERGIA` | Flussi di energia | 1.0 |
| `CL_FORMAZIONE` | Formazione | 1.0 |
| `CL_FORMAZIONE_ATT` | Attività di formazione | 1.0 |
| `CL_FORMA_INNOVAZ` | Forma di innovazione | 1.0 |
| `CL_FORMA_VENDITA` | Forma di vendita | 1.0 |
| `CL_FORMGIUR` | Forma giuridica | 1.0 |
| `CL_FORMGIUR_MADRE` | Forma giuridica | 1.0 |
| `CL_FORZE_LAV` | Forze di lavoro | 1.0 |
| `CL_FREQ` | Frequenza | 1.0 |
| `CL_FREQUENCY` | Fréquence | 1.0 |
| `CL_FREQUENZA2` | Frequenza delle attività | 1.0 |
| `CL_FREQ_NC8` | Frequenza | 1.0 |
| `CL_FREQ_NST` | Frequenza | 1.0 |
| `CL_GENERE` | Orientamento sessuale | 1.0 |
| `CL_GENEREEDIT` | Genere editoriale | 1.0 |
| `CL_GENITORI` | Genitori | 1.0 |
| `CL_GESTIONE` | Gestione | 1.0 |
| `CL_GETTITO` | Destinazione gettito | 1.0 |
| `CL_GIORNOSETT` | Giorno della settimana | 1.0 |
| `CL_GIUDIZIO_TIPO` | Giudizio sulla fiducia | 1.0 |
| `CL_GIUD_DIFFICOLTA` | Giudizio gradi difficoltà | 1.0 |
| `CL_GIUD_RISEC` | Giudizio sulle risorse economiche | 1.0 |
| `CL_GIUD_SPESA` | Giudizio spesa | 1.0 |
| `CL_GIUST_CORTE` | Distretto corte di appello | 1.0 |
| `CL_GIUST_GRADO` | Grado di giudizio | 1.0 |
| `CL_GIUST_MATERIA` | Materia | 1.0 |
| `CL_GIUST_MATERIA1` | Materia dei procedimenti | 1.0 |
| `CL_GIUST_MOVIMENTO` | Movimento dei procedimenti | 1.0 |
| `CL_GIUST_REATO` | Tipo reato | 1.0 |
| `CL_GIUST_UFFICIO` | Ufficio giudiziario | 1.0 |
| `CL_GIUST_UFFICIO1` | Ufficio giudiziario | 1.0 |
| `CL_GIUST_UFFICIO2` | Ufficio giudiziario | 1.0 |
| `CL_GRADI_GIUDIZIO1` | Gradi di giudizio | 1.0 |
| `CL_GRUPPO_CORSOLAU` | Gruppo di corsi di laurea | 1.0 |
| `CL_HEALTHSTAT_NOTE` | Mortalità per territorio di evento - Note | 1.0 |
| `CL_HOUCOND_NOTE` | Condizioni economiche delle famiglie e disuguaglianze - Note | 1.0 |
| `CL_ICHA_HC` | Tipo di funzioni di assistenza sanitaria | 1.0 |
| `CL_ICHA_HF` | Tipi di finanziamento per assistenza sanitaria | 1.0 |
| `CL_ICHA_HP` | Soggetto erogatore di assistenza sanitaria | 1.0 |
| `CL_ICNPO` | Settore di attività non profit | 1.0 |
| `CL_IIRRIGATION` | Irrigazione | 1.0 |
| `CL_IMPIEGO` | Tipo impiego | 1.0 |
| `CL_IMPORTOEURO` | Classe di importo | 1.0 |
| `CL_IMPOSTA` | Tipo imposta | 1.0 |
| `CL_INDCOSTR_NOTE` | Industria e costruzioni - Note | 1.0 |
| `CL_INQUINANTI` | Elementi inquinanti | 1.0 |
| `CL_INTERSEZIONE` | Intersezione | 1.0 |
| `CL_INT_PREV` | Intervallo di previsione | 1.0 |
| `CL_ISC_AT_AD` | Ateneo e Area didattica | 1.0 |
| `CL_ISO` | Classificazione geopolitica | 1.0 |
| `CL_ISTATTERR` | Territorio ufficiale Istat | 1.0 |
| `CL_ISTATTERR_NOTE` | Codifica ufficiale territoriale Istat | 1.0 |
| `CL_ISTITUTO_SAN` | Tipo di istituto | 1.0 |
| `CL_ITTER107` | Territorio | 1.0 |
| `CL_ITTER107_TESTCLONE` | Territorio | 1.1 |
| `CL_IT_ACL2008` | Tipo attività | 1.0 |
| `CL_JUSTSEC_NOTE` | Giustizia e sicurezza - Note | 1.0 |
| `CL_LABWAGES_NOTE` | Lavoro e retribuzioni - Note | 1.0 |
| `CL_LAV_POLATTIVE` | Politiche attive del lavoro | 1.0 |
| `CL_LINEE_POVERTA` | Linee di povertà | 1.0 |
| `CL_LINGUA` | Language | 1.0 |
| `CL_LIVELLO` | Level | 1.0 |
| `CL_LIVELLO_GIUDIZIO` | Giudizio | 1.0 |
| `CL_LOCALE` | Tipo locale | 1.0 |
| `CL_LOCATION` | Emplacement | 1.0 |
| `CL_LOCSTRADALE` | Localizzazione | 1.0 |
| `CL_LUNGHEZZA` | Lunghezza | 1.0 |
| `CL_LUOGO` | Tipo di luogo | 1.0 |
| `CL_LUOGOEVENTO` | Luogo evento | 1.0 |
| `CL_MALATTIE` | MALATTIE | 1.0 |
| `CL_MANODOPERA` | Categoria di manodopera | 1.0 |
| `CL_MATERIA` | Materia trattata | 1.0 |
| `CL_MATERIALE_ARCHIV` | Tipologia di materiale | 1.0 |
| `CL_MATERIALE_EWMFA` | Tipo di materiale | 1.0 |
| `CL_MERCATO` | Mercato | 1.0 |
| `CL_MESE` | Mese di celebrazione | 1.0 |
| `CL_MESE2` | Mese | 1.0 |
| `CL_MISURA1` | Misura | 1.0 |
| `CL_MISURA_AVQ` | Misura avq | 1.0 |
| `CL_MISURA_SICUREZZA` | Misura di sicurezza | 1.0 |
| `CL_MODACQ` | Modalità di acquisizione | 1.0 |
| `CL_MODATTIV` | Modalità attività | 1.0 |
| `CL_MOTIVINGR` | Motivo di ingresso | 1.0 |
| `CL_MOTIVOPS1` | Motivo del permesso | 1.0 |
| `CL_MOTIVO_ATT` | Motivo | 1.0 |
| `CL_MOTIVO_GIUDIZ` | MOTIVO GIUDIZIO | 1.0 |
| `CL_MOTIVO_UTENZA` | Motivo utenza | 1.0 |
| `CL_MOTIVO_VIAGGIO` | Motivo prevalente del viaggio | 1.0 |
| `CL_NATGIUR` | Natura giuridica | 1.0 |
| `CL_NATGIUR1` | Natura giuridica | 1.0 |
| `CL_NATPROD` | Natura della produzione | 1.0 |
| `CL_NATURAINCIDENTE` | Natura dell incidente | 1.0 |
| `CL_NATURA_REATO` | Natura del reato | 1.0 |
| `CL_NST2007` | Tipo merce | 1.0 |
| `CL_NST_R` | Tipo merce NST_R | 1.0 |
| `CL_NUMEROSITA` | numerosità | 1.0 |
| `CL_NUMERO_COMPONENTI` | Numero di componenti | 1.0 |
| `CL_NUMROMANO` | Numero romano | 1.0 |
| `CL_N_ORDINALI` | Numeri ordinali | 1.0 |
| `CL_OBIETTIVI` | Obiettivi aziendali | 1.0 |
| `CL_OBS_STATUS` | Stato del dato osservato | 1.0 |
| `CL_OPINIONI` | Opinioni | 1.0 |
| `CL_ORA` | Ora | 1.0 |
| `CL_ORDINE` | Order | 1.0 |
| `CL_ORDINESCOL` | Ordine scolastico | 1.0 |
| `CL_ORDINESCOL2` | Ordine scolastico | 1.0 |
| `CL_ORD_LIVELLO` | Ordine di livello | 1.0 |
| `CL_ORGANIZZAZIONE` | Organizzazione | 1.0 |
| `CL_ORIGINE_DESTINAZIONE` | Origine destinazione | 1.0 |
| `CL_ORIG_RIS` | Origine della risorsa | 1.0 |
| `CL_OSTACOLI` | Ostacoli | 1.0 |
| `CL_OTE` | Orientamento tecnico economico | 1.0 |
| `CL_PAESI` | Paese | 1.0 |
| `CL_PATOLOGIA` | Tipo di patologia | 1.0 |
| `CL_PENA` | Pena | 1.0 |
| `CL_PENSIONATO` | Tipo pensionato | 1.0 |
| `CL_PENSIONE` | Tipo pensione | 1.0 |
| `CL_PERIODICITA1` | Periodicita | 1.0 |
| `CL_PERSONALE` | Qualifica professionale | 1.0 |
| `CL_PMA` | Metodo di procreazione medicalmente assistita | 1.0 |
| `CL_POPOLA_NOTE` | Note per popolazione e famiglie | 1.0 |
| `CL_PORTI` | Porti | 1.0 |
| `CL_POSIZPROF` | Posizione professionale | 1.0 |
| `CL_POSIZ_GIU` | Posizione giuridica | 1.0 |
| `CL_POS_FAM` | Posizione nella famiglia | 1.0 |
| `CL_POS_NUCLEO` | Posizione nel nucleo | 1.0 |
| `CL_PRECEDENTE` | Precedente | 1.0 |
| `CL_PRENOTAZIONI` | Prenotazioni | 1.0 |
| `CL_PRESAFFITTI` | Presenza affitti imputati | 1.0 |
| `CL_PRESENZA` | Presenza | 1.0 |
| `CL_PRESENZAMUSEO` | Archivio | 1.0 |
| `CL_PRESTAZIONE` | Tipo prestazione | 1.0 |
| `CL_PRES_LUOGO` | Presenza in un luogo | 1.0 |
| `CL_PRICE_NOTE` | Prezzi note | 1.0 |
| `CL_PROBL_ZONRES` | Presenza di problemi nella zona di residenza | 1.0 |
| `CL_PROC_LAVORAZIONE` | Processo di lavorazione | 1.0 |
| `CL_PRODCONS_AGRI` | Input e output di prodotti agricoli | 1.0 |
| `CL_PRODOTTI1` | Attività non finanziarie | 1.0 |
| `CL_PRODOTTO` | Prodotto | 1.0 |
| `CL_PRODOTTO_CAPITALE` | Prodotto | 1.0 |
| `CL_PROD_ENERG` | Categoria di prodotto | 1.0 |
| `CL_PROD_LATT_CAS` | Prodotti lattiero caseari | 1.0 |
| `CL_PROFESSIONE` | Professione | 1.0 |
| `CL_PROFESSIONE1` | Professione 2011 | 1.0 |
| `CL_PROFESSIONE2` | Lavoro | 1.0 |
| `CL_PROFILO_PROF` | Profilo professionale | 1.0 |
| `CL_PROVA_INQUINANTI` | PROVA_INQUINANTI | 1.0 |
| `CL_PROV_DEST` | Contesto provenienza o destinazione | 1.0 |
| `CL_PROV_DEST_Z` | Zona provenienza o destinazione | 1.0 |
| `CL_PUBADMIN_NOTE` | Pubbliche amministrazioni e istituzioni private - Note | 1.0 |
| `CL_QUANTILE` | Quantile | 1.0 |
| `CL_QUINTO` | Quinto | 1.0 |
| `CL_RACNAMUNF` | Raccordo tra totali | 1.0 |
| `CL_REATI_PS` | Tipo di reato | 1.0 |
| `CL_REDDITO_PRINCIPALE` | Reddito principale | 1.0 |
| `CL_REDPRINC` | Reddito principale | 1.0 |
| `CL_REDPRINC1` | Fonte principale di reddito | 1.0 |
| `CL_REF_PERIOD` | Période de référence | 1.0 |
| `CL_REF_POP_NOTE` | Unità di analisi | 1.0 |
| `CL_REGIME` | Regime di ricovero | 1.0 |
| `CL_REGIME_ORARIO` | Regime orario | 1.0 |
| `CL_REPARTO` | Reparto di dimissione | 1.0 |
| `CL_RETESUPP` | Rete di supporto | 1.0 |
| `CL_RICERCA` | Tipo di ricerca | 1.0 |
| `CL_RIFERIMENTO` | Riferimento | 1.0 |
| `CL_RIF_BISOGNO` | Riferimento evento rispetto a un bisogno | 1.0 |
| `CL_RIF_TIME` | Riferimento evento rispetto a un periodo | 1.0 |
| `CL_RISORSE_NATURALI` | Risorse naturali | 1.0 |
| `CL_RITO1` | Rito | 1.0 |
| `CL_RUOLO` | Ruolo | 1.0 |
| `CL_RUOLO_FAM` | Ruolo in famiglia | 1.0 |
| `CL_RUOLO_NUCLEO` | Posizione nel nucleo | 1.0 |
| `CL_SCENARIO` | Scenario | 1.0 |
| `CL_SDGS_CONDPROF` | Condizione professionale | 1.0 |
| `CL_SDGS_INDICATOR` | Indicatore SDGs | 1.0 |
| `CL_SDGS_MISURA` | Misura | 1.0 |
| `CL_SDGS_TIPCOM` | Tipologia comunale | 1.0 |
| `CL_SDGS_URBAN` | Grado di urbanizzazione | 1.0 |
| `CL_SERVICE_NOTE` | Servizi - Note | 1.0 |
| `CL_SERVIZIO_AEREO_TIPO` | Tipo di servizio aereo | 1.0 |
| `CL_SERVIZIO_PRF` | Servizio | 1.0 |
| `CL_SERVIZIO_PUBB` | Servizio pubblico | 1.0 |
| `CL_SETTIST` | Settore istituzionale | 1.0 |
| `CL_SETTISTSEC2010` | Settore istituzionale | 1.0 |
| `CL_SETTITOLARE` | Settore del titolare | 1.0 |
| `CL_SETTORE` | Settore | 1.0 |
| `CL_SETTORE_TIPO` | Tipo settore | 1.0 |
| `CL_SETTORE_USO` | Settore uso | 1.0 |
| `CL_SEX` | Sexe | 1.0 |
| `CL_SEXISTAT1` | Sesso | 1.0 |
| `CL_SIGNIFICATO_ATT` | Significato | 1.0 |
| `CL_SIR_INDICATORS` | Indicatori SIR | 1.0 |
| `CL_SIR_INDICATORS_TEST` | Indicatori SIR | 1.0 |
| `CL_SIR_INDICATOR_NOTE` | Indicatore - Note | 1.0 |
| `CL_SIR_IND_DESCR_NOTE` | Descrizione indicatore SIR | 1.0 |
| `CL_SIR_IND_FORMULA_NOTE` | Formula indicatore SIR | 1.0 |
| `CL_SITO_NAT` | Sito naturale | 1.0 |
| `CL_SI_NO` | Si e no | 1.0 |
| `CL_SI_NO_AZ` | Si e no rispetto ad una azione | 1.0 |
| `CL_SMS` | Specializzazione medica | 1.0 |
| `CL_SODDISFAZIONE` | Soddisfazione | 1.0 |
| `CL_SPESA_CEPA` | CEPA | 1.0 |
| `CL_SPESA_COFOG` | Funzioni di spesa COFOG | 1.0 |
| `CL_STATCIV2` | Stato civile | 1.0 |
| `CL_STATI_MORBOSI` | Stati morbosi | 1.0 |
| `CL_STATOLONG` | Stato longitudinale | 1.0 |
| `CL_STATO_ATTIVITA` | Stato di attività | 1.0 |
| `CL_STATO_AUTORIZ_CERT` | Stato autorizzazione e - o certificazione | 1.0 |
| `CL_STATO_OCCUPAZ` | Stato di occupazione | 1.0 |
| `CL_STATO_PATRIMONIALE` | Stato patrimoniale | 1.0 |
| `CL_STEREOTIPI` | Stereotipi | 1.0 |
| `CL_STRATEGIE` | Strategie aziendali | 1.0 |
| `CL_STRATEGIE_IMP` | Strategia impresa | 1.0 |
| `CL_STRIPRODUTTIVA` | Storia riproduttiva | 1.0 |
| `CL_STRUTTURE` | Tipo di convivenza | 1.0 |
| `CL_SUPERFICIE` | Classi di superficie | 1.0 |
| `CL_SUS_DOMAIN` | Domini per indicatori di sostenibilità | 1.0 |
| `CL_TAGLIO_CREDITO` | Taglio dei titoli di credito | 1.0 |
| `CL_TERANT` | Terapia antalgica | 1.0 |
| `CL_TERRIT_NOTE` | Note | 1.0 |
| `CL_TERR_NUTZ_PROVA` | CL_TERR_NUTZ_PROVA | 1.0 |
| `CL_TEST` | Dimensione di prova | 1.0 |
| `CL_TIME` | Temps | 1.0 |
| `CL_TIPASSISTDOM` | Tipo di assistenza domiciliare | 1.0 |
| `CL_TIPCOLTIV` | Tipo coltivazione | 1.0 |
| `CL_TIPCOPPIA` | Tipologia di coppia | 1.0 |
| `CL_TIPCORSOLAUREA` | Tipologia di corso di laurea | 1.0 |
| `CL_TIPDATOUNIV` | Tipologia dato | 1.0 |
| `CL_TIPDISABILITA` | Tipologia di disabilità | 1.0 |
| `CL_TIPEDIZIONE` | Tipo di edizione | 1.0 |
| `CL_TIPENTEGEST1` | Tipo ente | 1.0 |
| `CL_TIPENTSPE` | Tipo spesa | 1.0 |
| `CL_TIPGESTMUSEO` | Tipo di gestione | 1.0 |
| `CL_TIPINDASSDOM` | Tipo di indicatore | 1.0 |
| `CL_TIPINDICSPESE` | Tipo di indicatore | 1.0 |
| `CL_TIPINDSOCEDU` | Tipo di indicatore | 1.0 |
| `CL_TIPMUSEO` | Tipologia | 1.0 |
| `CL_TIPMUSEO1` | Tipologia | 1.0 |
| `CL_TIPOAUT` | Tipo di autore | 1.0 |
| `CL_TIPOENTE` | Enti previdenziali | 1.0 |
| `CL_TIPOINT` | Tipo di intervento | 1.0 |
| `CL_TIPOITTER` | Tipo territorio | 1.0 |
| `CL_TIPOITTER1` | Tipo territorio | 1.0 |
| `CL_TIPOLOGIA_FAMILIARE1` | Tipologia familiare | 1.0 |
| `CL_TIPOLOGIA_FAMILIARE2` | Tipologia familiare | 1.0 |
| `CL_TIPOLOGIA_FAM_ANZIANI` | Famiglia con anziani | 1.0 |
| `CL_TIPOLOGIA_FAM_INAB` | Famiglia con inabili | 1.0 |
| `CL_TIPOLOGIA_FAM_MINORI` | Famiglia con figli minori | 1.0 |
| `CL_TIPOLOG_PREZZO` | Tipologia di prezzo | 1.0 |
| `CL_TIPOVIOLENZA` | Tipo di violenza | 1.0 |
| `CL_TIPO_ALLEVAMENTO` | Tipo allevamento | 1.0 |
| `CL_TIPO_ALLOGGIO` | Tipo alloggio | 1.0 |
| `CL_TIPO_ALLOGGIO2` | Tipologia di esercizio | 1.0 |
| `CL_TIPO_ATTIVITA` | Tipo di attività | 1.0 |
| `CL_TIPO_ATTIVITASAN` | Tipo di attività | 1.0 |
| `CL_TIPO_ATTO_NOT` | Tipologia di atto notarile | 1.0 |
| `CL_TIPO_CARICO` | Tipo di carico | 1.0 |
| `CL_TIPO_CONTRATTO` | Tipo contratto | 1.0 |
| `CL_TIPO_CONTROLLO` | Tipo controllo | 1.0 |
| `CL_TIPO_CONV` | Tipo di convenzione | 1.0 |
| `CL_TIPO_CONV_BIS` | Tipo di convenzione | 1.0 |
| `CL_TIPO_DATA_SDGS_NOMEA` | Serie SDGs | 1.0 |
| `CL_TIPO_DATO10` | Tipo dato | 1.0 |
| `CL_TIPO_DATO11` | Tipo dato | 1.0 |
| `CL_TIPO_DATO12` | Tipo dato | 1.0 |
| `CL_TIPO_DATO13` | Tipo dato | 1.0 |
| `CL_TIPO_DATO14` | Tipo dato | 1.0 |
| `CL_TIPO_DATO15` | Tipo dato | 1.0 |
| `CL_TIPO_DATO16` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO17` | Tipologia aggregato | 1.0 |
| `CL_TIPO_DATO19` | Tipo dato | 1.0 |
| `CL_TIPO_DATO2` | Tipo indice | 1.0 |
| `CL_TIPO_DATO20` | Tipo Dato | 1.0 |
| `CL_TIPO_DATO21` | Tipologia aggregato | 1.0 |
| `CL_TIPO_DATO22` | Tipo dato | 1.0 |
| `CL_TIPO_DATO23` | Tipo dato | 1.0 |
| `CL_TIPO_DATO24` | Tipo dato | 1.0 |
| `CL_TIPO_DATO25` | Tipo dato | 1.0 |
| `CL_TIPO_DATO26` | Tipologia aggregato | 1.0 |
| `CL_TIPO_DATO27` | Tipologia aggregato | 1.0 |
| `CL_TIPO_DATO29` | Data type | 1.0 |
| `CL_TIPO_DATO3` | Tipo dato | 1.0 |
| `CL_TIPO_DATO30` | Tipo dato | 1.0 |
| `CL_TIPO_DATO31` | Tipo data | 1.0 |
| `CL_TIPO_DATO32` | Tipo dato | 1.0 |
| `CL_TIPO_DATO33` | Tipo dato | 1.0 |
| `CL_TIPO_DATO33_DETT` | Tipo dato dettaglio | 1.0 |
| `CL_TIPO_DATO34` | Tipo dato | 1.0 |
| `CL_TIPO_DATO35` | Tipo dato | 1.0 |
| `CL_TIPO_DATO36` | Tipo dato | 1.0 |
| `CL_TIPO_DATO37` | Tipo dato | 1.0 |
| `CL_TIPO_DATO38` | Tipo dato | 1.0 |
| `CL_TIPO_DATO39` | Dottori di ricerca | 1.0 |
| `CL_TIPO_DATO4` | Tipo dato | 1.0 |
| `CL_TIPO_DATO40` | Tipo dato | 1.0 |
| `CL_TIPO_DATO5` | Tipo variabile | 1.0 |
| `CL_TIPO_DATO6` | Tipo dato | 1.0 |
| `CL_TIPO_DATO7` | Tipo dato | 1.0 |
| `CL_TIPO_DATO8` | Tipo dato | 1.0 |
| `CL_TIPO_DATOLAU` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_1522` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_AMB` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_AVQ` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_AVQ_PROVA` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_BANCA_ITA` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_BOSBIL` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_BRANCA` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CAPITALE` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CAVEMIN` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CENERG` | Typo dato | 1.0 |
| `CL_TIPO_DATO_CENS_POP` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CIS` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CN1` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_CONSUMIF` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CTL` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CU` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_CVSTRA` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_DCCN_FP` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_DCCN_SI` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_DIPL` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_FAM` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_FITO` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_FOL` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_INVEST` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_ISTR` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_LAU` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_MEF` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_NOE` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_OCC` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_PIL_SEC2010` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_PRINCAGGREG` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_PRODUTT` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_SDGS` | Serie SDGs | 1.0 |
| `CL_TIPO_DATO_SDS_ICT` | Tipo dato sds ict | 1.0 |
| `CL_TIPO_DATO_SEQNZCONTI` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_SEQNZCONTI1` | Tipo aggregato | 1.0 |
| `CL_TIPO_DATO_SERV_SOC` | Tipo dato | 1.0 |
| `CL_TIPO_DATO_VIAGGI` | Tipo Dato | 1.0 |
| `CL_TIPO_DATO_VIOLENZA` | Tipo dato | 1.0 |
| `CL_TIPO_DECISIONE` | Tipo di decisione | 1.0 |
| `CL_TIPO_FONTE` | Tipologia di fonte | 1.0 |
| `CL_TIPO_FONTENERG` | Fonte energetica | 1.0 |
| `CL_TIPO_FONTERINN` | Tipologia della fonte rinnovabile | 1.0 |
| `CL_TIPO_INCIDENTE` | Tipo di incidente | 1.0 |
| `CL_TIPO_MERCE` | NC8 sintesi | 1.0 |
| `CL_TIPO_MEZZO` | Tipo mezzo | 1.0 |
| `CL_TIPO_MEZZOTRASP1` | Mezzo utilizzato | 1.0 |
| `CL_TIPO_MOTIVO1` | Motivo prevalente | 1.0 |
| `CL_TIPO_PENSIONE` | Tipologia di pensione | 1.0 |
| `CL_TIPO_PENSIONE1` | Tipologia di pensione | 1.0 |
| `CL_TIPO_PRODOTTOCOMM` | Tipo di prodotto | 1.0 |
| `CL_TIPO_RIFIUTO` | Tipo rifiuto | 1.0 |
| `CL_TIPO_SCUOLA` | Tipo di scuola superiore | 1.0 |
| `CL_TIPO_SCUOLA2` | Tipo di scuola superiore | 1.0 |
| `CL_TIPO_STRUTTURASAN` | Tipo di struttura | 1.0 |
| `CL_TIPO_STRUTTURASAN1` | Tipo di struttura | 1.0 |
| `CL_TIPO_SUPERFICIE` | Tipo superficie | 1.0 |
| `CL_TIPO_VIAGGIO2` | Tipo di viaggio | 1.0 |
| `CL_TIPPRESIDIO` | Tipologia presidio | 1.0 |
| `CL_TIPSERVSOC` | Tipo di servizio sociale | 1.0 |
| `CL_TIPSERVSOCEDU` | Servizio socio-educativo per la prima infanzia | 1.0 |
| `CL_TIPUTENZA` | Tipologia utente | 1.0 |
| `CL_TIPUTENZA1` | Tipologia utente | 1.0 |
| `CL_TIPUTENZA2` | Tipologie utenti | 1.0 |
| `CL_TIPVIOLPARTNER` | Tipo di violenza | 1.0 |
| `CL_TIPVIOLUOMINI` | Tipo di violenza | 1.0 |
| `CL_TIP_FAM` | Tipologia della famiglia | 1.0 |
| `CL_TIP_NUCL` | Tipo di nucleo familiare | 1.0 |
| `CL_TIP_OCCUP` | Tipologia di occupazione | 1.0 |
| `CL_TITOLO_CREDITO` | Titolo di credito | 1.0 |
| `CL_TITOLO_STUDIO` | Titolo di studio | 1.0 |
| `CL_TITOLO_STUDIO_CENS` | Titolo studio cens | 1.0 |
| `CL_TIT_POSSESSO` | Titolo posesso | 1.0 |
| `CL_TRASMISSIONE` | Trasmissione | 1.0 |
| `CL_TRASPORTO_TIPO` | Tipo di trasporto | 1.0 |
| `CL_TRATTAMENTO` | Tipo trattamento | 1.0 |
| `CL_TYPPURCH` | Abitazioni compravendute | 1.0 |
| `CL_TYP_BODY` | Enti previdenziali | 1.0 |
| `CL_T_BIS` | T_BIS | 1.0 |
| `CL_UNIT` | Unité | 1.0 |
| `CL_UNITA_PROD` | Unità produttive | 1.0 |
| `CL_UNIT_MEASURE` | UnitÃ  di misura | 1.0 |
| `CL_UNIT_MULT` | Unit multiplier | 1.0 |
| `CL_USO_ENERGIA` | Uso energia | 1.0 |
| `CL_USO_ENERGIA1` | Energia | 1.0 |
| `CL_UTILTERR` | Utilizzazione terreni | 1.0 |
| `CL_VAL` | Valutazione | 1.0 |
| `CL_VARICT` | Tipo dato | 1.0 |
| `CL_VERSAMENTO` | Tipo versamento | 1.0 |
| `CL_VIOLENZA_ASSISTITA` | Violenza assistita | 1.0 |
| `CL_VISITE` | Tipo visita | 1.0 |
| `CL_VOTO_ALFAB` | Voto licenza | 1.0 |
| `CL_VOTO_NUM` | Voto | 1.0 |
| `CL_YES_NO_RETIRED` | Presenza di pensionati | 1.0 |
| `CL_Y_UNE_PLF` | Presenza disoccupato | 1.0 |
| `CL_ZONA` | Zona | 1.0 |
| `CL_ZONA_ALTIM` | Zona altimetrica | 1.0 |

## Dataflow per tema

### Single Exit Point (`SEP`): 556 dataflow

#### Agricoltura

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_1015` | Coltivazioni | `DCSP_COLTIVAZIONI` |
| `101_1030` | Prodotti agroalimentari di qualità DOP/IGP e STG | `DCSP_DOPIGP` |
| `101_1033` | Macellazioni | `DCSP_MACELLAZIONI` |
| `101_1039` | Agriturismo - comuni | `DCSP_AGRITURISMO_COM` |
| `101_1077` | Prodotti di qualità DOP/IGP e STG: operatori - dati comunali | `DCSP_DOPIGP_COM` |
| `101_12` | Prezzi dei prodotti agricoli | `DCSP_PREZZIAGR` |
| `101_148` | Risultati economici delle aziende agricole | `DCSP_RICAREA` |
| `101_22` | Fitosanitari | `DCSP_FITOSANITARI` |
| `101_959` | Latte e prodotti lattiero caseari | `DCSP_LATTE` |
| `101_961` | Consistenze degli allevamenti | `DCSP_CONSISTENZE` |
| `101_962` | Import export di bestiame | `DCSP_LIVESTIMPEXP` |
| `101_965` | Agriturismo | `DCSP_AGRITURISMO` |
| `102_974` | Struttura delle aziende agricole | `DCSP_SPA` |
| `104_466` | Fertilizzanti | `DCSP_FERTILIZZANTI` |

#### Industria e Costruzioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `111_111` | Indicatori permessi di costruire | `DCSC_PERM_RAP1` |
| `111_263` | Fiducia delle imprese manifatturiere | `DCSC_FIDIMPRMAN` |
| `111_40` | Fiducia delle imprese costruzioni | `DCSC_FIDIMPRCOSTR` |
| `114_191` | Indice dei nuovi ordinativi e del fatturato dei prodotti industriali | `DCSC_ORDFATT` |
| `115_168` | Produzione industriale in quantità e valore | `DCSP_PRODCOM` |
| `115_333` | Indice della produzione industriale | `DCSC_INDXPRODIND_1` |
| `115_362` | Indice della produzione nelle costruzioni | `DCSC_INDXPRODCOSTR_1` |
| `11_111` | Edilizia residenziale - dati annuali | `DCSC_RESID_CONSTR` |
| `1_111` | Indicatori permessi di costruire - dal 2000 al 2009 | `DCSC_PERM_RAP1_SER_INT` |

#### CAT_729_995_97024

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_1035` | Servizi bancari - dati comunali | `DCAT_SERVBANC_COM` |
| `161_268` | Risultati economici delle imprese - reg. | `DCSP_SBSREG` |
| `183_285` | Unità locali e addetti | `DICA_ASIAULP` |
| `30_1008` | Reddito delle persone fisiche (Irpef) - comuni | `MEF_REDDITIIRPEF_COM` |
| `41_983` | Incidenti, morti e feriti - comuni | `DCIS_INCIDMORFER_COM` |
| `41_993` | Veicoli - Pubblico registro automobilistico - comuni | `DCIS_VEICOLIPRA_COM` |
| `43_994` | Istituti di cura - comuni | `DCIS_OSPED_COM` |
| `56_1045` | Iscritti all'università - comune dell'ateneo | `DCIS_ISCRITTI_COM_A` |
| `56_1046` | Iscritti all'università - comune di residenza | `DCIS_ISCRITTI_COM_R` |
| `60_1004` | Musei ed istituzioni similari - comuni | `DCIS_MUSVIS_COM` |
| `729_1050` | Superfici territoriali | `DCCV_CARGEOMOR_ST_COM` |
| `729_995` | Caratteristiche geo-morfologiche dei comuni | `DCCV_CARGEOMOR_COM` |

#### Servizi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_1057` | Trasporto ferroviario | `DCSC_TRAFERR` |
| `117_262` | Fiducia delle imprese servizi | `DCSC_FIDIMPRSERV` |
| `117_266` | Fiducia delle imprese del commercio | `DCSC_FIDCOMM` |
| `119_367` | Indice del fatturato dei servizi | `DCSC_FATTSERVIZ_1` |
| `120_337` | Indice delle vendite del commercio al dettaglio | `DCSC_COMMDET_1` |
| `121_329` | Road freight carriage by category of transport | `DCSC_TRAMERCIS2` |
| `121_330` | Trasporto merci su strada | `DCSC_TRAMERCIS1` |
| `121_331` | Trasporto aereo | `DCSC_INDTRAEREO` |
| `121_393` | Trasporto marittimo | `DCSC_TRAMAR` |
| `122_54` | Capacità degli esercizi ricettivi e Movimento dei clienti negli esercizi ricettivi | `DCSC_TUR` |

#### Pubbliche amministrazioni e istituzioni private

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `123_712` | Indicatori di bilancio e dati sul personale delle unità istituzionali | `DCAR_INDBILPER` |
| `123_713` | Numero e tipo di unità istituzionali | `DCAR_UI` |
| `123_840` | Attività e organizzazione delle unità istituzionali | `DCAR_INDCENS_PA` |
| `124_1156` | Stato patrimoniale delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_STATPAT_UNI` |
| `124_1157` | Conto economico delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_CONTECON_UNI` |
| `124_229` | Stato patrimoniale delle camere di commercio - euro | `DCAR_STATPATCC` |
| `124_231` | Entrate delle unità istituzionali locali (euro) | `DCAR_ENTIST` |
| `124_232` | Spese delle unità istituzionali locali (euro) | `DCAR_SPEIST` |
| `124_322` | Conto economico delle camere di commercio - euro | `DCAR_CONTECON_CC` |
| `124_722` | Conto economico delle Asl, aziende ospedaliere, aziende ospedaliere universitarie, policlinici e IRCCS (migliaia di euro) | `DCAR_CONTECON_ASLAO` |
| `160_233` | Enti previdenziali - numero di dipendenti | `DCAR_ENTPREVDIP` |
| `160_234` | Enti previdenziali - spese (migliaia di euro) | `DCAR_ENTPREVSPE` |
| `160_235` | Enti previdenziali - entrate (migliaia di euro) | `DCAR_ENTPREVENT` |
| `160_753` | Enti nazionali di previdenza e assistenza sociale S13 - numero di dipendenti | `DCAR_ENTPREVDIP_PA` |
| `160_754` | Enti nazionali di previdenza e assistenza sociale S13 - entrate (migliaia di euro) | `DCAR_ENTPREVENT_PA` |
| `160_755` | Enti nazionali di previdenza e assistenza sociale S13 - spese (migliaia di euro) | `DCAR_ENTPREVSPE_PA` |

#### Ambiente ed energia

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `12_323` | Impianti di depurazione delle acque reflue urbane | `DCCV_IMPDEP` |
| `12_340` | Prelievo di acqua per uso potabile | `DCCV_PRELACQ` |
| `12_60` | Distribuzione di acqua potabile | `DCCV_CONSACQUA` |
| `18_157` | Bilancio energetico | `DCCV_BILENERG` |
| `18_635` | Consumi energetici delle famiglie | `DCCV_CENERG` |
| `609_1` | Ambiente urbano | `DCCV_URBANENV` |
| `9_951` | Cave e miniere | `DCCV_CAVE_MIN` |

#### COEWEB

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `139_176` | Importazioni ed esportazioni per paese e merce Ateco 2007 | `DCSP_COEIMPEX1` |
| `DF_DCSE_CPA_AT2007_COE_OPT_A_REG_ALL_PROV_LAZIO` | CPAteco 2007 dato annuale a livello provinciale - dal 1991 - Lazio | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_AT2007_COE_OPT_A_REG_ALL_REG` | CPAteco 2007 dato annuale a livello provinciale - dal 1991 - Regioni | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_ATECO2007_COE_A_M_CONJ_FIL1` | CPA Ateco 2007 dati annuali e mensili a livello nazionale (filtro 1) | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_ATECO2007_COE_A_M_CONJ_FIL2` | CPA Ateco 2007 dati annuali e mensili a livello nazionale (filtro 2) | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_ATECO2007_COE_A_M_CONJ_FIL3` | CPA Ateco 2007 dati annuali e mensili a livello nazionale (filtro 3) | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_ATECO2007_COE_A_Q_CONJ_PROV_LAZIO` | CPA Ateco 2007 dati annuali e trimestrali a livello provinciale - Lazio | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_CPA_ATECO2007_COE_A_Q_CONJ_REG` | CPA Ateco 2007 dati annuali e trimestrali a livello regionale | `DCSE_CPA_ATECO2007_COE_OPT` |
| `DF_DCSE_NC8_A_M_CONJ_2_EXP1` | Nomenclatura combinata (NC8) (quantità e valore) dati mensili (Filtro EXP1) | `DCSE_NC8_VQ_OPT` |
| `DF_DCSE_NC8_A_M_CONJ_2_EXP2` | Nomenclatura combinata (NC8) (quantità e valore) dati mensili (Filtro EXP1) | `DCSE_NC8_VQ_OPT` |

#### Prezzi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `140_180` | Nic - mensili sino al 2010 (base 1995) | `DCSP_NICUNOB` |
| `143_1043` | Indici dei prezzi alla produzione delle costruzioni | `DCSC_INDPREPROCOSTR` |
| `143_222` | Indice dei prezzi all'importazione - dati mensili | `DCSC_PREIMPIND` |
| `143_497` | Prezzi delle abitazioni (Ipab) | `DCSP_IPAB` |
| `145_360` | Prezzi alla produzione dell'industria | `DCSC_PREZZPIND_1` |
| `145_361` | Costi di costruzione | `DCSC_FABBRESID_1` |
| `145_376` | Prezzi alla produzione dei servizi | `DCSC_PREZPRODSERV_1` |
| `167_33` | Nic - mensili dal 2011 al 2015 (base 2010) | `DCSP_NICUNOBB2010` |
| `167_742` | Nic - medie annue dal 2016 (base 2015) | `DCSP_NIC2B2015` |
| `167_743` | Nic - pesi dal 2016 | `DCSP_NIC3B2015` |
| `167_744` | Nic - mensili dal 2016 (base 2015) | `DCSP_NIC1B2015` |
| `167_745` | Nic - mensili dal 2026 (base 2025) | `DCSP_NIC1B2025` |
| `167_746` | Nic – pesi dal 2026 - Ecoicop 2 | `DCSP_NIC3EC2` |
| `167_747` | Nic - medie annue dal 2026 (base 2025) - Ecoicop 2 | `DCSP_NIC2B2025` |
| `168_2` | Ipca - mensili e trimestrali dal 2001 al 2015 (base 2005) | `DCSP_IPCA1` |
| `168_307` | Ipca - mensili a tassazione costante (base 2025) | `DCSP_IPCATC1B2025` |
| `168_6` | Ipca - pesi dal 2001 | `DCSP_IPCA3` |
| `168_7` | Ipca - pesi dal 1996 - Ecoicop 2 | `DCSP_IPCA3EC2` |
| `168_756` | Ipca - mensili a tassazione costante (base 2015) | `DCSP_IPCATC1B2015` |
| `168_757` | Ipca - medie annue a tassazione costante (base 2015) | `DCSP_IPCATC2B2015` |
| `168_758` | Ipca - medie annue dal 2001 (base 2015) | `DCSP_IPCA2B2015` |
| `168_760` | Ipca - mensili dal 2001 (base 2015) | `DCSP_IPCA1B2015` |
| `168_761` | Ipca - mensili dal 1996 (base 2025) | `DCSP_IPCA1B2025` |
| `168_762` | Ipca - medie annue dal 1996 (base 2025) - Ecoicop 2 | `DCSP_IPCA2B2025` |
| `169_745` | Foi - mensili dal 2016 (base 2015) | `DCSP_FOI1B2015` |
| `169_746` | Foi - medie annue dal 2016 (base 2015) | `DCSP_FOI2B2015` |
| `169_747` | Foi - pesi dal 2016 | `DCSP_FOI3B2015` |
| `169_748` | Foi - mensili dal 2026 (base 2025) | `DCSP_FOI1B2025` |
| `169_749` | Foi - pesi dal 1996 - Ecoicop 2 | `DCSP_FOI3EC2` |
| `169_750` | Foi - medie annue dal 2026 (base 2025) - Ecoicop 2 | `DCSP_FOI2B2025` |

#### Lavoro e retribuzioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `149_319` | Tensione contrattuale | `DCSC_RETRCONTR1T` |
| `149_327` | Orario contrattuale, ferie e altre riduzioni orarie - dipendenti a tempo pieno | `DCSC_RETRCONTR1O` |
| `149_577` | Posizioni lavorative alle dipendenze | `DCSC_OROS_1` |
| `150_105` | Occupati per ore settimanali lavorate e numero di ore settimanali lavorate procapite | `DCCV_ORELAVMED` |
| `150_1168` | Tasso di occupazione - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXOCCUMENS1_UNT2020` |
| `150_1169` | Forze lavoro - dati mensili - regolamento precedente (fino al 2020) | `DCCV_FORZLVMENS1_UNT2020` |
| `150_1170` | Occupati - dati mensili - regolamento precedente (fino al 2020) | `DCCV_OCCUPATIMENS1_UNT2020` |
| `150_1171` | Tasso di attività - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXATVTMENS1_UNT2020` |
| `150_1172` | Tasso di attività - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_TAXATVTDE1_UNT2020` |
| `150_1173` | Forze di lavoro - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_FORZLVDE1_UNT2020` |
| `150_1174` | Occupati - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_OCCUPATITDE1_UNT2020` |
| `150_1175` | Tasso di occupazione - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_TAXOCCUDE1_UNT2020` |
| `150_1188` | Occupati (migliaia) - regolamento precedente (fino al 2020) | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1189` | Tasso di occupazione - regolamento precedente (fino al 2020) | `DCCV_TAXOCCU1_UNT2020` |
| `150_1190` | Forze di lavoro - regolamento precedente (fino al 2020) | `DCCV_FORZLV1_UNT2020` |
| `150_1191` | Tasso di attività - regolamento precedente (fino al 2020) | `DCCV_TAXATVT1_UNT2020` |
| `150_872` | Tasso di occupazione - dati mensili | `DCCV_TAXOCCUMENS1` |
| `150_873` | Forze lavoro - dati mensili | `DCCV_FORZLVMENS1` |
| `150_875` | Occupati - dati mensili | `DCCV_OCCUPATIMENS1` |
| `150_876` | Tasso di attività - dati mensili | `DCCV_TAXATVTMENS1` |
| `150_880` | Tasso di attività - dati trimestrali destagionalizzati | `DCCV_TAXATVTDE1` |
| `150_881` | Forze di lavoro - dati trimestrali destagionalizzati | `DCCV_FORZLVDE1` |
| `150_882` | Occupati - dati trimestrali destagionalizzati | `DCCV_OCCUPATITDE1` |
| `150_883` | Tasso di occupazione - dati trimestrali destagionalizzati | `DCCV_TAXOCCUDE1` |
| `150_908` | Forze di lavoro | `DCCV_FORZLV1` |
| `150_915` | Tasso di occupazione | `DCCV_TAXOCCU1` |
| `150_916` | Tasso di attività | `DCCV_TAXATVT1` |
| `150_938` | Occupati (migliaia) | `DCCV_OCCUPATIT1` |
| `151_1176` | Tasso di disoccupazione - dati mensili- regolamento precedente (fino al 2020) | `DCCV_TAXDISOCCUMENS1_UNT2020` |
| `151_1177` | Disoccupati - dati mensili - regolamento precedente (fino al 2020) | `DCCV_DISOCCUPTMENS1_UNT2020` |
| `151_1178` | Tasso di disoccupazione - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_TAXDISOCCUDE1_UNT2020` |
| `151_1179` | Disoccupati - dati trimestrali destagionalizzati - regolamento precedente (fino al 2020) | `DCCV_DISOCCUPTDE1_UNT2020` |
| `151_1192` | Disoccupati - regolamento precedente (fino al 2020) | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1193` | Tasso di disoccupazione - regolamento precedente (fino al 2020) | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_874` | Tasso di disoccupazione - dati mensili | `DCCV_TAXDISOCCUMENS1` |
| `151_877` | Disoccupati - dati mensili | `DCCV_DISOCCUPTMENS1` |
| `151_884` | Tasso di disoccupazione - dati trimestrali destagionalizzati | `DCCV_TAXDISOCCUDE1` |
| `151_885` | Disoccupati - dati trimestrali destagionalizzati | `DCCV_DISOCCUPTDE1` |
| `151_914` | Tasso di disoccupazione | `DCCV_TAXDISOCCU1` |
| `151_929` | Disoccupati | `DCCV_DISOCCUPT1` |
| `152` | Inattivi | `DCCV_INATTIV1` |
| `152_1180` | Tasso di inattività - dati mensili- regolamento precedente (fino al 2020) | `DCCV_TAXINATTMENS1_UNT2020` |
| `152_1181` | Inattivi - dati mensili- regolamento precedente (fino al 2020) | `DCCV_INATTIVMENS1_UNT2020` |
| `152_1182` | Tasso di inattività - dati trimestrali destagionalizzati- regolamento precedente (fino al 2020) | `DCCV_TAXINATTDE1_UNT2020` |
| `152_1183` | Inattivi - dati trimestrali destagionalizzati- regolamento precedente (fino al 2020) | `DCCV_INATTIVDE1_UNT2020` |
| `152_1185` | Inattivi- regolamento precedente (fino al 2020) | `DCCV_INATTIV1_UNT2020` |
| `152_1196` | Tasso di inattività- regolamento precedente (fino al 2020) | `DCCV_TAXINATT1_UNT2020` |
| `152_878` | Tasso di inattività - dati mensili | `DCCV_TAXINATTMENS1` |
| `152_879` | Inattivi - dati mensili | `DCCV_INATTIVMENS1` |
| `152_886` | Tasso di inattività - dati trimestrali destagionalizzati | `DCCV_TAXINATTDE1` |
| `152_887` | Inattivi - dati trimestrali destagionalizzati | `DCCV_INATTIVDE1` |
| `152_913` | Tasso di inattività | `DCCV_TAXINATT1` |
| `152_928` | Inattivi | `DCCV_INATTIV1` |
| `154_373` | Indicatori - Imprese con dipendenti | `DCSC_COSTLAVULAOROS_1` |
| `155_274` | Retribuzioni contrattuali nella Pubblica amministrazione | `DCSC_RETRCASSCOMPPA` |
| `155_318` | Retribuzioni contrattuali per tipo di contratto | `DCSC_RETRCONTR1C` |
| `155_358` | Retribuzioni contrattuali per settore economico (Ateco) | `DCSC_RETRATECO1` |
| `155_374` | Retribuzioni lorde - Imprese con dipendenti | `DCSC_RETRULAOROS_1` |
| `172_1197` | Indicatori complementari - regolamento precedente (fino al 2020) | `DCCV_COMPL1_UNT2020` |
| `172_1198` | NEET (giovani non occupati e non in istruzione e formazione) - regolamento precedente (fino al 2020) | `DCCV_NEET1_UNT2020` |
| `172_926` | Indicatori complementari | `DCCV_COMPL1` |
| `172_931` | NEET (giovani non occupati e non in istruzione e formazione) | `DCCV_NEET1` |
| `532_1195` | Popolazione per condizione professionale - regolamento precedente (fino al 2020) | `DCCV_POPCOND1_UNT2020` |
| `532_930` | Popolazione per condizione professionale | `DCCV_POPCOND1` |
| `533_957` | Retribuzioni orarie dei dipendenti del settore privato | `DCSC_RACLI` |
| `534_1037` | Ore lavorate - Imprese con dipendenti | `DCSC_ORE10_2` |
| `534_1038` | Posti vacanti - Imprese con dipendenti | `DCSC_POSTIVAC_2` |
| `534_49` | Ore lavorate - Imprese con almeno 500 dipendenti | `DCSC_GI_ORE` |
| `534_50` | Posizioni lavorative - Imprese con almeno 500 dipendenti | `DCSC_GI_OCC` |
| `535_194` | Retribuzioni lorde - Imprese con almeno 500 dipendenti | `DCSC_GI_RE` |
| `536_193` | Imprese con almeno 500 dipendenti | `DCSC_GI_COS` |
| `536_278` | Imprese ed enti pubblici con almeno 10 dipendenti | `DCSC_COSTLAVSTRUT_1` |
| `536_279` | Imprese ed enti pubblici con almeno 10 dipendenti - nuova metodologia | `DCSC_COSTLAVSTRUT_1` |
| `723_1036` | Famiglie - condizione occupazionale | `DCCV_FAMCOND1` |
| `723_1040` | Individui per ruolo in famiglia - condizione occupazionale | `DCCV_RUOLOFAMCOND` |
| `723_1041` | Coppie - condizione occupazionale | `DCCV_COPPIECOND` |
| `723_1206` | Famiglie - condizione occupazionale - regolamento precedente (fino al 2020) | `DCCV_FAMCOND1_UNT2020` |
| `723_1207` | Coppie - condizione occupazionale - regolamento precedente (fino al 2020) | `DCCV_COPPIECOND_UNT2020` |
| `723_1208` | Individui per ruolo in famiglia - condizione occupazionale- regolamento precedente (fino al 2020) | `DCCV_RUOLOFAMCOND_UNT2020` |

#### Istruzione e formazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `158_149` | Scuola dell'infanzia | `DCIS_INFANZIA` |
| `158_150` | Scuola primaria | `DCIS_PRIMARIA` |
| `158_151` | Scuola secondaria di primo grado | `DICIS_SCUOLSEC1` |
| `158_260` | Scuola secondaria di secondo grado | `DCIS_SCUOLESECOND2` |
| `159_17` | Alunni con disabilità | `DCIS_ALUNNIDIS` |
| `159_18` | Scuole con alunni con disabilità e figure per l'integrazione | `DCIS_SCUOLEDIS` |
| `159_19` | Scuole con alunni con sordità e presenza comunicatori | `DCIS_SCUOLESORDI` |
| `392_584` | Dottorati - caratteristiche socio-demografiche e curriculum | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_585` | Dottorati - retribuzione e orario di lavoro | `DCCV_TRANSIZ_DOTT_REDDITO` |
| `392_586` | Dottorati - mobilità territoriale | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_636` | Dottorati - condizione occupazionale | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_708` | Dottorati - ricerca di lavoro e soddisfazione | `DCCV_TRANSIZ_DOTT_SODDIS` |
| `52_1044` | Scuole | `DCIS_SCUOLE` |
| `52_1045` | Scuole | `DCIS_SCUOLE1` |
| `52_1194` | Popolazione 15 anni e oltre per titolo di studio - regolamento precedente (fino al 2020) | `DCCV_POPTIT1_UNT2020` |
| `52_1203` | Giovani dai 18 ai 24 anni d'età che abbandonano prematuramente gli studi - regolamento precedente (fino al 2020) | `DCCV_ESL_UNT2020` |
| `56_1135` | Docenti universitari | `DCIS_DOCENTI1` |
| `56_188` | Docenti universitari 2007-2011 | `DCIS_DOCENTI` |
| `56_189` | Indicatori sull'università | `INDUNIV` |
| `56_190` | Laureati | `DCIS_LAUREATI` |
| `56_258` | Immatricolati | `DCIS_IMMATRIC` |
| `56_259` | Iscritti all'università | `DCIS_ISCRITTI` |
| `56_77` | Servizi per gli alunni con disabilità | `DCIS_SANSCUOLE` |
| `56_857` | Immatricolati | `DCIS_IMMATRIC1` |
| `56_858` | Iscritti all'università | `DCIS_ISCRITTI1` |
| `612_933` | Laureati - caratteristiche socio-demografiche e curriculum | `DCCV_LAU_DEM_FORM` |
| `612_937` | Laureati - ricerca di lavoro | `DCCV_LAU_RIC` |
| `612_939` | Laureati - condizione occupazionale | `DCCV_LAU_OCCUP_RED` |
| `613_934` | Diplomati - caratteristiche socio-demografiche e curriculum | `DCCV_DIPL_DEM_FORM` |
| `613_935` | Diplomati - condizione occupazionale e retribuzione | `DCCV_DIPL_OCCUP_REDD` |
| `613_936` | Diplomati - ricerca di lavoro | `DCCV_DIPL_RIC` |

#### Imprese

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `161_267` | Risultati economici delle imprese | `DCSP_SBSNAZ` |
| `183_1163` | Unità locali e addetti - territorio anno riferimento dati | `DICA_ASIAULP_TERRIFDATA` |
| `183_203` | Imprese - occupati | `DICA_ACDP` |
| `183_207` | Imprese - lavoratori esterni per compensi percepiti e periodo di attività | `DICA_AESTCP` |
| `183_208` | Imprese - lavoratori esterni | `DICA_AESTLP` |
| `183_275` | Imprese - lavoratori indipendenti | `DICA_AINDP` |
| `183_276` | Imprese - lavoratori temporanei | `DICA_AINTP` |
| `183_277` | Imprese e addetti | `DICA_ASIAUE1P` |
| `183_286` | Imprese - lavoratori dipendenti | `DICA_ADIPWP` |
| `183_332` | Unità locali - lavoratori dipendenti | `DICA_ASIAULOCCP` |
| `183_336` | Imprese - lavoratori dipendenti beneficiari di sgravi contributivi | `DICA_ADIPPP` |
| `183_464` | Imprese - occupati per titolo di studio | `DICA_TISTUDIO` |
| `6_20` | Ricerca e Sviluppo | `DCSP_RS` |
| `6_39` | ICT nelle imprese con almeno 10 addetti | `DCSP_ICT` |
| `6_471` | Innovazione nelle imprese con almeno 10 addetti | `DCSP_LACIS` |
| `6_471_TS` | Innovazione nelle imprese con almeno 10 addetti - fino al 2020 | `DCSP_LACIS` |
| `6_64` | Clima di fiducia delle imprese | `DCSC_IESI` |
| `83_277` | Imprese agricole e addetti | `DICA_ASIAAGR` |
| `8_277` | Imprese - Ent (1 impresa corrisponde a 1 o più unità giuridiche attive) | `DICA_ASIAUE1P_ENT` |

#### Conti nazionali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `162_1058` | Sequenza dei conti trimestrali per settore istituzionale - Conti versione 2014 | `DCCN_ISTITUZ_QNA_B14` |
| `162_1064` | Sequenza dei conti trimestrali per settore istituzionale | `DCCN_ISTITUZ_QNA1` |
| `162_633` | Sequenza dei conti trimestrali per settore istituzionale | `DCCN_ISTITUZ_QNA` |
| `163_1226` | Principali aggregati trimestrali di Contabilità Nazionale | `DCCN_QNA1` |
| `163_144` | Aggregati dei conti per branca di attività (NACE Rev.1.1) - edizione settembre 2011 | `DCCN_AGGREGBRANCAQ` |
| `163_156` | Conto economico delle risorse e degli impieghi e contributi alla crescita del Pil | `DCCN_SQCQ` |
| `163_184` | Prodotto interno lordo e principali componenti | `DCCN_PILQ` |
| `163_24` | Principali aggregati trimestrali di Contabilità Nazionale - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `163_241` | Spesa per consumi finali delle famiglie - edizioni fino ad agosto 2014 | `DCCN_CONSFAMQ` |
| `163_246` | Costi e margini per branca di attività (NACE Rev.1.1) - edizione settembre 2011 | `DCCN_COSTMARGQ` |
| `163_247` | Prodotto interno lordo lato produzione - edizioni fino ad agosto 2014 | `DCCN_PILPRODQ` |
| `163_250` | Investimenti fissi lordi - edizioni fino ad agosto 2014 | `DCCN_INVESTIQ` |
| `163_253` | Conto economico delle risorse e degli impieghi - edizioni fino ad agosto 2014 | `DCCN_SEQZCONTIQ` |
| `163_257` | Occupazione per branca di attività (NACE Rev.1.1) - edizione settembre 2011 | `DCCN_OCCUPQ` |
| `163_296` | Aggregati dei conti per branca di attività (NACE Rev.2) - edizioni dicembre 2011 - agosto 2014 | `DCCN_AGGREGBRANCAQREV2` |
| `163_299` | Costi e margini per branca di attività (NACE Rev.2) - edizioni dicembre 2011 - giugno 2014 | `DCCN_COSTMARGQREV2` |
| `163_300` | Occupazione per branca di attività (NACE Rev.2) - edizioni dicembre 2011 - giugno 2014 | `DCCN_OCCUPQREV2` |
| `163_88` | Occupazione per branca di attività | `DCCN_OCCQSEC2010` |
| `1_1064` | Sequenza dei conti trimestrali per settore istituzionale - edizioni ottobre 2019 - luglio 2024 | `DCCN_ISTITUZ_QNA1_B19` |
| `1_184` | Prodotto interno lordo e principali componenti - edizioni ottobre 2019 - settembre 2024 | `DCCN_PILQ_B19` |
| `1_88` | Occupazione per branca di attività e popolazione - edizioni ottobre 2019 - settembre 2024 | `DCCN_OCCQSEC2010_B19` |
| `270_239` | Investimenti fissi lordi per branca proprietaria (NACE Rev.1.1) - edizione ottobre 2010 | `DCCN_CAPITALT` |
| `270_242` | Spesa per consumi finali delle famiglie - edizioni fino a novembre 2013 | `DCCN_CONSFAMT` |
| `270_243` | Spesa per consumi finali della Pa - edizioni fino a novembre 2013 | `DCCN_CONSPAT` |
| `270_248` | Prodotto interno lordo lato produzione - edizioni fino a novembre 2013 | `DCCN_PILPRODT` |
| `270_254` | Sequenza dei conti - edizioni fino a novembre 2013 | `DCCN_SEQZCONTIT` |
| `270_298` | Aggregati dei conti per branca di attività (NACE Rev.2) - edizioni fino a novembre 2013 | `DCCN_AGGREGBRANCATREV2` |
| `270_301` | Occupazione per branca di attività (NACE Rev.2) - edizioni fino a novembre 2013 | `DCCN_OCCUPTREV2` |
| `270_303` | Investimenti fissi lordi per branca proprietaria (NACE Rev.2) - edizioni febbraio 2012 - novembre 2013 | `DCCN_CAPITALTREV2` |
| `284_103` | Principali aggregati per branca di attività (Nace Rev.2) - edizioni ottobre 2011 - marzo 2014 | `DCCN_AGGREGBRANCANREV2` |
| `284_104` | Valori pro capite - edizioni ottobre 2011 - marzo 2014 | `DCCN_VALPROCAPN` |
| `284_159` | Prodotto interno lordo e principali componenti - edizioni fino a marzo 2014 | `DCCN_AGGRPIL` |
| `284_238` | Investimenti fissi lordi, stock di capitale e ammortamenti per tipo di investimento e branca proprietaria (Nace Rev.1.1) - edizioni precedenti ottobre 2011 | `DCCN_CAPITALN` |
| `284_240` | Spesa per consumi finali delle famiglie - edizioni fino a marzo 2014 | `DCCN_CONSFAMN` |
| `284_249` | Investimenti - edizioni fino a marzo 2014 | `DCCN_INVESTIN` |
| `284_252` | Sequenza dei conti - edizioni fino a marzo 2014 | `DCCN_SEQZCONTIN` |
| `284_302` | Investimenti fissi lordi, stock di capitale e ammortamenti per tipo di investimento e branca proprietaria (Nace Rev.2) - edizioni ottobre 2011 - marzo 2014 | `DCCN_CAPITALNREV2` |
| `284_9` | Occupazione regolare ed irregolare - edizioni ottobre 2011 - marzo 2014 | `DCCN_OCCUPNREV2` |
| `285_245` | Contributi alla crescita del PIL - edizioni fino ad agosto 2014 | `DCCN_CONTRIBQ` |
| `2_505` | Sequence of accounts - editions from September 2019 to March 2024 | `DCCN_SQCN_B19` |
| `2_506` | Prodotto interno lordo e principali componenti - edizioni settembre 2019 - marzo 2024 | `DCCN_PILN_B19` |
| `2_507` | Occupazione regolare e irregolare per branca di attività e popolazione - edizioni settembre 2019 - marzo 2024 | `DCCN_OCCNSEC2010_B19` |
| `395_344` | Sequenza dei conti trimestrali per settore istituzionale - Conti versione 2011 | `DCCN_SEQCONTIASQ` |
| `396_61` | Reddito disponibile delle famiglie nelle regioni italiane - edizione ottobre 2010 | `DCCN_SEQCONTIRFT` |
| `3_156` | Conto economico delle risorse e degli impieghi e contributi alla crescita del Pil - edizioni ottobre 2019 - settembre 2024 | `DCCN_SQCQ_B19` |
| `4_1063` | Sequenza dei conti per settore istituzionale e stock di attività non finanziarie - edizioni ottobre 2019 - aprile 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_805` | Occupazione per branca di attività - edizioni ottobre 2019 - aprile 2024 | `DCCN_OCCSISEC2010_B19` |
| `5_42` | Conto trimestrale - edizioni ottobre 2019 - luglio 2024 | `DCCN_FPQ_B19` |
| `5_815` | Conto annuale - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_94` | Uscite annuali per sottosettore - edizioni ottobre 2019 - aprile 2024 | `DCCN_OTEPPA_B19` |
| `669_1073` | Gettito delle imposte ambientali versione 2014 | `DCCN_IMPAMB1_B14` |
| `669_1080` | Emissioni atmosferiche NAMEA (NACE Rev. 2) versione 2014 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1081` | Conti dei flussi fisici di energia (PEFA) versione 2014 | `DCCN_PEFA_B14` |
| `669_1113` | Spese per la protezione dell'ambiente versione 2014 | `DCCN_SPESAPROTAMB_B14` |
| `669_1116` | Conti dei flussi di materia versione 2014 | `DCCN_FLUMAT_B14` |
| `669_1119` | Conti dei beni e servizi ambientali versione 2014 | `DCCN_EGSS_B14` |
| `669_964` | Gettito delle imposte ambientali | `DCCN_IMPAMB0` |
| `669_967` | Emissioni atmosferiche NAMEA (NACE Rev. 2) versione 2011 | `DCCN_CONTIEMATMREV1` |
| `71_1028` | Conti dei beni e servizi ambientali - classificazione CEP | `DCCN_EGSS1` |
| `71_953` | Spese per la protezione dell'ambiente - classificazione CEP | `DCCN_SPESAPROTAMB1` |
| `72_1028` | Contributi e altri trasferimenti a fini ambientali | `DCCN_ESST` |
| `730_1006` | Sequenza dei conti - edizioni ottobre 2014 - aprile 2019 | `DCCN_SQCN_B14` |
| `730_1047` | Prodotto interno lordo e principali componenti - edizioni ottobre 2014 - aprile 2019 | `DCCN_PILN_B14` |
| `730_1048` | Principali aggregati annnuali di contabilità nazionale - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14` |
| `730_1049` | Occupazione regolare, irregolare e popolazione - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCNSEC2010_B14` |
| `732_1051` | Conto economico delle risorse e degli impieghi e contributi alla crescita del Pil - edizioni ottobre 2014 - agosto 2019 | `DCCN_SQCQ_B14` |
| `732_1052` | Prodotto interno lordo e principali componenti - edizioni ottobre 2014 - agosto 2019 | `DCCN_PILQ_B14` |
| `732_1053` | Principali aggregati trimestrali di Contabilità Nazionale - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14` |
| `732_1054` | Occupazione per branca di attività - edizioni ottobre 2014 - agosto 2019 | `DCCN_OCCQSEC2010_B14` |
| `733_1055` | Sequenza dei conti e stock di attività non finanziarie, per settore istituzionale - edizioni ottobre 2015 - aprile 2019 | `DCCN_ISTITUZ_ANA_B14` |
| `733_1056` | Occupazione per branca di attività - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCSISEC2010_B14` |
| `734_1059` | Conto trimestrale - edizioni gennaio 2016 - giugno 2019 | `DCCN_FPQ_B14` |
| `734_1060` | Conto annuale - edizioni fino ad aprile 2019 | `DCCN_FPA_B14` |
| `734_1061` | Uscite annuali per sottosettore - edizioni fino ad aprile 2019 | `DCCN_OTEPPA_B14` |
| `737_1082` | Sequenza dei conti - edizioni ottobre 2014 - dicembre 2018 | `DCCN_SQCT_B14` |
| `737_1083` | Prodotto interno lordo lato produzione - edizioni ottobre 2014 - dicembre 2018 | `DCCN_PILT_B14` |
| `737_1084` | Principali aggregati territoriali di Contabilità nazionale - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14` |
| `737_1087` | Occupazione regolare, irregolare e popolazione - edizioni ottobre 2014 - dicembre 2018 | `DCCN_OCCTSEC2010_B14` |
| `737_1093` | Reddito disponibile delle famiglie nelle regioni italiane - edizioni novembre 2015 - dicembre 2018 | `DCCN_ISTITUZ_TNA_B14` |
| `750_1117` | Conti della branca agricoltura, silvicoltura e pesca - versione 2014 | `DCCN_VAAGSIPET_B14` |
| `750_1118` | Conti della branca agricoltura, silvicoltura e pesca - versione 2011 | `DCCN_VAAGSIPET_B11` |
| `760_1140` | Sistema dei conti della sanità - versione 2014 | `DCCN_SHA_B14` |
| `7_953` | Spese per la protezione dell'ambiente - edizioni febbraio 2020 - febbraio 2024 | `DCCN_SPESAPROTAMB_B19` |
| `91_963` | Sistema dei conti della sanità | `DCCN_SHA` |
| `92_1225` | Principali aggregati annnuali di contabilità nazionale | `DCCN_ANA1` |
| `92_143` | Principali aggregati per branca di attività - (Nace Rev.1.1) - edizioni precedenti ottobre 2011 | `DCCN_AGGREGBRANCAN` |
| `92_504` | Principali aggregati annnuali di contabilità nazionale - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_505` | Sequenza dei conti | `DCCN_SQCN` |
| `92_506` | Prodotto interno lordo e principali componenti | `DCCN_PILN` |
| `92_507` | Occupazione regolare e irregolare | `DCCN_OCCNSEC2010` |
| `93_1095` | Reddito disponibile delle famiglie nelle regioni italiane | `DCCN_ISTITUZ_TNA1` |
| `93_209` | Aggregati dei conti per branca di attività (NACE Rev.1.1) - edizione ottobre 2010 | `DCCN_AGGREGBRANCAT` |
| `93_256` | Occupazione per branca di attività economica (NACE Rev.1.1) - edizione ottobre 2010 | `DCCN_OCCUPT` |
| `93_379` | Occupazione regolare ed irregolare | `DCCN_OCCTSEC2010` |
| `93_382` | Sequenza dei conti | `DCCN_SQCT` |
| `93_48` | Conti della branca agricoltura, silvicoltura e pesca | `DCCN_VAAGSIPET` |
| `93_498` | Prodotto interno lordo lato produzione | `DCCN_PILT` |
| `93_500` | Principali aggregati territoriali di Contabilità Nazionale - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `94_1063` | Stock di attività non finanziarie e sequenza dei conti per settore istituzionale | `DCCN_ISTITUZ_ANA1` |
| `94_251` | Sequenza dei conti - edizioni fino a settembre 2015 | `DCCN_SEQCONTIASA` |
| `94_335` | Occupazione per branca di attività - edizioni marzo 2012 e marzo 2013 | `DCCN_OCCUPIREV2` |
| `94_571` | Sequenza dei conti e stock di attività non finanziarie, per settore istituzionale | `DCCN_ISTITUZ_ANA` |
| `94_805` | Occupazione per branca di attività | `DCCN_OCCSISEC2010` |
| `95_42` | Conto trimestrale | `DCCN_FPQ` |
| `95_815` | Conto annuale per sottosettore | `DCCN_FPA` |
| `95_94` | Uscite annuali per sottosettore | `DCCN_OTEPPA` |
| `96_1068` | Conti della Protezione sociale versione 2014 | `DCCN_PROTSOC_B14` |
| `96_1069` | Conti della Protezione sociale versione 2011 | `DCCN_PROTSOC_B11` |
| `97_1027` | Conti dei flussi fisici di energia (PEFA) | `DCCN_PEFA` |
| `97_1028` | Conti dei beni e servizi ambientali | `DCCN_EGSS` |
| `97_187` | Emissioni atmosferiche NAMEA (NACE Rev.2) | `DCCN_CONTIEMATMREV2` |
| `97_26` | Gettito delle imposte ambientali | `DCCN_IMPAMB1` |
| `97_334` | Conti dei flussi di materia | `DCCN_FLUMAT` |
| `97_366` | Conti della Protezione sociale | `DCCN_PROTSOC` |
| `97_79` | Emissioni atmosferiche NAMEA (NACE Rev.1.1) | `DCCN_CONTIEMATM` |
| `97_932` | Conti dell'impiego di energia versione 2014 | `DCCN_PRODENER` |
| `97_953` | Spese per la protezione dell'ambiente | `DCCN_SPESAPROTAMB` |
| `98_1066` | Misure di produttività - Conti versione 2014 | `DCCN_PRODUTTIVITA_B14` |
| `98_1067` | Misure di produttività - Conti versione 2011 | `DCCN_PRODUTTIVITA_B11` |
| `98_197` | Misure di produttività | `DCCN_PRODUTTIVITA` |
| `999_1226` | Valore aggiunto generato dall'economia non osservata per componente e branca di attività | `DCCN_NOE` |

#### Popolazione e famiglie

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `164_164` | Popolazione residente ricostruita - Anni 2002-2019 | `DCIS_RICPOPRES2011` |
| `164_279` | Popolazione residente ricostruita - Anni 1982-1991 | `DCIS_RICPOPRES1991` |
| `164_305` | Popolazione residente ricostruita - Anni 1991-2001 | `DCIS_RICPOPRES2001` |
| `164_346` | Popolazione residente ricostruita - Anni 1952-1971 | `DCIS_RICPOPRES1971` |
| `164_347` | Popolazione residente ricostruita - Anni 1972-1981 | `DCIS_RICPOPRES1981` |
| `165_1167` | Previsioni delle famiglie - Anni 2025-2050 | `DCIS_PREVFAM` |
| `165_1245` | Previsioni comunali della popolazione - Anni 2025-2050 | `DCIS_PREVCOM` |
| `165_1300` | Previsioni delle forze di lavoro - Anni 2025-2050 | `DCIS_PREVFOL` |
| `165_889` | Previsioni della popolazione - Anni 2025-2080 | `DCIS_PREVDEM1` |
| `22_1201` | Popolazione semi-super centenaria (105 anni e più) | `DCIS_SSCENT` |
| `22_1240` | Popolazione italiana residente all'estero - bilancio | `DCIS_POPITAESTBIL` |
| `22_1262` | Popolazione italiana residente all'estero | `DCIS_POPITAEST` |
| `22_289` | Popolazione residente al 1° gennaio | `DCIS_POPRES1` |
| `22_289_LT` | Popolazione residente al 1° gennaio - provincia di Latina | `DCIS_POPRES1` |
| `22_293` | Indicatori demografici | `DCIS_INDDEMOG1` |
| `22_315` | Popolazione residente - bilancio | `DCIS_POPORESBIL1` |
| `22_389` | Popolazione residente al 1° gennaio - ultimo anno disponibile | `DCIS_POPRES1` |
| `24_1149` | Unioni civili-Caratteristiche demografiche | `DCIS_UNIONDEMO` |
| `24_1150` | Unioni civili - Indicatori | `DCIS_UNIONIND` |
| `24_1151` | Unioni civili - Caratteristiche socio-professionali | `DCIS_UNIONISOC` |
| `24_1152` | Unioni civili - Cittadinanza | `DCIS_UNIONICIT` |
| `24_186` | Matrimoni | `DCIS_MATRDEMO` |
| `24_386` | Matrimoni - Caratteristiche socio-professionali | `DCIS_MATRIMONI_SOC` |
| `24_446` | Matrimoni - Cittadinanza | `DCIS_MATRIMONICIT` |
| `24_447` | Sposi - Caratteristiche demografiche | `DCIS_SPOSI` |
| `24_84` | Matrimoni - Indicatori | `DCIS_MATRIND` |
| `25_1242` | Intenzioni di fecondità | `DCCV_FERTINT1` |
| `25_326` | Indicatori di fecondità | `DCIS_FECONDITA1` |
| `25_74` | Nati vivi | `DCIS_NATI2` |
| `25_944` | Tavole di fecondità per ordine di nascita | `DCIS_ARCH_FEC` |
| `26_29` | Decessi | `DCIS_DECESSI` |
| `26_295` | Tavole di mortalità | `DCIS_MORTALITA1` |
| `272_1164` | Relazioni di parentela e reti di supporto | `DCCV_RELAZ_PARENT` |
| `27_349` | Separazioni - Indicatori 2008-2014 | `DCIS_SEPARAZIND` |
| `27_355` | Divorzi - Indicatori 2008-2014 | `DCIS_DIVORZIND` |
| `27_384` | Separazioni - Caratteristiche demografiche 2008-2014 | `DCIS_SEPARAZDEMCONG` |
| `27_385` | Divorzi - Caratteristiche demografiche 2008-2014 | `DCIS_DIVORDEMCONG` |
| `27_467` | Separazioni - Caratteristiche demografiche | `DCIS_SEPARAZDEMCONG1` |
| `27_468` | Separazioni - Caratteristiche socio-professionali | `DCIS_SEPARAZSOC1` |
| `27_469` | Separazioni - Caratteristiche e figli | `DCIS_SEPARAZFIG1` |
| `27_470` | Divorzi - Caratteristiche demografiche | `DCIS_DIVORDEMCONG1` |
| `27_474` | Separazioni - Indicatori | `DCIS_SEPARAZIND1` |
| `27_475` | Divorzi - Caratteristiche socio-professionali | `DCIS_DIVSOC1` |
| `27_731` | Separazioni - caratteristiche e figli minori affidati 2008-2014 | `DCIS_SEPARAZFIG` |
| `27_748` | Separazioni - Caratteristiche socio-professionali 2008-2014 | `DCIS_SEPARAZSOC` |
| `27_749` | Divorzi - Caratteristiche socio-professionali 2008-2014 | `DCIS_DIVSOC` |
| `27_814` | Divorzi - Caratteristiche e figli minori affidati 2008-2014 | `DCIS_DIVFIG` |
| `27_945` | Divorzi - Caratteristiche e figli | `DCIS_DIVFIG1` |
| `27_946` | Divorzi - Indicatori | `DCIS_DIVORZIND1` |
| `28_185` | Migrazioni (Trasferimenti di residenza) | `DCIS_MIGRAZIONI` |
| `29_316` | Stranieri residenti - Bilancio | `DCIS_POPSTRBIL1` |
| `29_317` | Stranieri residenti al 1° gennaio - Cittadinanza | `DCIS_POPSTRCIT1` |
| `29_348` | Permessi di soggiorno dei cittadini non comunitari | `DCIS_PERMSOGG1` |
| `29_7` | Stranieri residenti al 1° gennaio | `DCIS_POPSTRRES1` |
| `29_849` | Acquisizioni di cittadinanza | `DCIS_ACQCITIZ` |
| `29_956` | Stranieri residenti e condizioni di vita | `DCIS_CV_STRA` |
| `82_87` | Aspetti della vita quotidiana - Famiglie | `DCCV_AVQ_FAMIGLIE` |

#### Vita quotidiana e opinione dei cittadini

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `174_321` | Attività quotidiane | `DCCV_ATTPRINC` |
| `174_322` | Attività quotidiane | `DCCV_ATTPRINC` |
| `174_65` | Distribuzione del carico di lavoro nelle coppie | `DCCV_ASIMMETRIA` |
| `174_66` | Tempo trascorso da solo o con altri | `DCCV_CONCHI` |
| `174_67` | Tempo trascorso da solo o con altri | `DCCV_CONCHI` |
| `174_80` | Attività quotidiane - persone in coppia | `DCCV_COPPIE` |
| `174_81` | Attività quotidiane -persone in coppia | `DCCV_COPPIE` |
| `174_82` | Luoghi frequentati | `DCCV_LUOGHI` |
| `174_83` | Luoghi frequentati | `DCCV_LUOGHI` |
| `33_291` | Inquinamento, criminalità e rumore nella zona in cui si vive | `DCCV_PROBLZONRES_2` |
| `83_63` | Aspetti della vita quotidiana | `DCCV_AVQ_PERSONE` |
| `83_85` | Aspetti della vita quotidiana - Persone | `DCCV_AVQ_PERSONE1` |
| `85_170` | Volontariato in organizzazioni | `DCSA_VOLON_ORG` |
| `85_171` | Volontariato in organizzazioni | `DCSA_VOLON_ORG1` |
| `85_83` | Volontariato con o senza organizzazioni | `DCSA_VOLON` |
| `85_84` | Volontariato con o senza organizzazioni | `DCSA_VOLON1` |

#### Condizioni economiche delle famiglie e disuguaglianze

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `30_264` | Fiducia dei consumatori | `DCSC_FIDCONS` |
| `31_124` | Spesa media mensile familiare | `DCCV_SPEMMFAM` |
| `31_163` | Comportamento di spesa delle famiglia | `DCCV_FAMCOMPORT` |
| `31_199` | Omogeneità della spesa per consumi regionale | `DCCV_INDCONSUMI` |
| `31_206` | Quinto di spesa della famiglia | `DCCV_SPQUINTO` |
| `31_213` | famiglie che hanno effettuato la spesa per alcune voci di spesa | `DCCV_SPEFFCOMP` |
| `31_214` | Dettaglio della spesa effettiva | `DCCV_SPEFFDETT` |
| `31_739` | Spese per consumi | `DCCV_SPEMEFAM` |
| `31_740` | Spese per consumi - Coicop 2018 | `DCCV_SPEMEFAM_COICOP_2018` |
| `32_221` | Omogeneità del reddito regionale | `DCCV_GINIREDD` |
| `32_223` | Famiglie per fonte di reddito | `DCCV_FONTEPRED` |
| `32_292` | Reddito netto | `DCCV_REDNETFAMFONTERED` |
| `32_38` | Quinto di reddito equivalente | `DCCV_QUINTOREDD` |
| `33_179` | Affollamento nell'abitazione | `DCCV_ABITAFFOLL` |
| `33_225` | Spesa per l'abitazione | `DCCV_ABITSPESA` |
| `33_290` | Titolo di godimento dell'abitazione (in affitto o di proprietà) | `DCCV_TITGODABIT` |
| `33_350` | Spesa per l'abitazione delle famiglie con componenti stranieri | `DCCV_ABITSPESA_STRA` |
| `33_4` | Abitazione danneggiata, umida o poco luminosa | `DCCV_ABITPROBL` |
| `34_178` | Incidenza di povertà assoluta familiare | `DCCV_INCPOVAFAM` |
| `34_198` | Incidenza di povertà relativa familiare | `DCCV_INCPOVRFAM` |
| `34_201` | Indicatori di povertà assoluta | `DCCV_INDPOVASS` |
| `34_202` | Indicatori di povertà relativa | `DCCV_INDPOVREL` |
| `34_204` | Intensità di povertà assoluta familiare | `DCCV_INTPOVAFAM` |
| `34_205` | Intensità di povertà relativa familiare | `DCCV_INTPOVRFAM` |
| `34_211` | Soglia di povertà assoluta | `DCCV_SOGLIAPOVA` |
| `34_212` | Soglia di povertà relativa | `DCCV_SOGLIAPOVR` |
| `34_215` | Famiglie con pagamenti arretrati | `DCCV_ARRETRATI` |
| `34_216` | Famiglie che non riescono a risparmiare o a far fronte a spese impreviste | `DCCV_IMPREV` |
| `34_217` | Famiglie che considerano un carico pesante alcune spese per l'abitazione o il rimborso di debiti | `DCCV_CARICOPES` |
| `34_218` | Famiglie che non possono permettersi alcuni beni durevoli | `DCCV_DIFFBENDUR` |
| `34_219` | Famiglie che hanno difficoltà nel pagamento di alcune spese | `DCCV_NOSOLDI` |
| `34_220` | Famiglie per reddito minimo per arrivare a fine mese senza difficoltà | `DCCV_REDDFINMES` |
| `34_226` | Famiglie per capacità di arrivare a fine mese | `PERCEPIT` |
| `34_280` | Famiglie che non possono permettersi alcune spese | `DCCV_FAMNOVOCISPESA` |
| `34_727` | Povertà nuove serie | `DCCV_POVERTA` |
| `34_728` | Povertà serie interrotte - 1997-2021 | `DCCV_POVERTA_BRKN1` |
| `498_1104` | Persone a rischio povertà o esclusione sociale | `DCCV_RISKPOV` |
| `DF_BULK_DCCV_INCOME_GINI` | Nota sul reddito familiare e sull'indice di Gini | `VIRTUALDSD` |

#### Salute e sanità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `39_1` | Indicatori di mortalità per causa per titolo di studio | `DCIS_IND_MORT_EDU` |
| `39_1005` | Suicidi - popolazione di 15 anni e oltre | `DCIS_SUICIDI` |
| `39_493` | Mortalità per territorio di evento | `DCIS_CMORTE1_EV` |
| `39_494` | Mortalità per territorio di residenza | `DCIS_CMORTE1_RES` |
| `39_57` | Cause multiple di morte | `DCIS_CMORTEM` |
| `39_700` | Mortalità infantile per territorio di evento | `DCIS_CMORTEINF2_EV` |
| `39_701` | Mortalità infantile per territorio di residenza | `DCIS_CMORTEINF2_RES` |
| `3_973` | Personale sanitario | `DCIS_HEALTH_CARE_WORKF` |
| `41_269_1` | Incidenti stradali con lesioni alle persone (Lazio) | `DCIS_INCIDENTISTR1` |
| `41_271` | Veicoli coinvolti in incidenti stradali | `DCIS_VEICOLIINCID1` |
| `41_287` | Indicatori di incidentalità stradale | `DCIS_INDINCIDENT` |
| `41_288` | Veicoli - Pubblico registro automobilistico | `DCIS_VEICOLIPRA` |
| `42_1108` | Interruzioni volontarie della gravidanza caratteristiche dell'evento | `DCIS_IVG_CARATTEV1` |
| `42_210` | Interruzioni volontarie della gravidanza - Migrazione | `DCIS_IVG_MIGRAZIONE` |
| `42_320` | Aborti spontanei - dimissioni rispetto al luogo di nascita della donna | `DCIS_ABORTISPONTN` |
| `42_324` | Aborti spontanei - dimissioni rispetto al luogo di residenza della donna | `DCIS_ABORTISPONTR` |
| `42_325` | Aborti spontanei - dimissioni rispetto al luogo dell'evento | `DCIS_ABORTISPONTL` |
| `42_70` | Interruzioni volontarie della gravidanza - caratteristiche della donna | `DCIS_IVG_CARATTDON` |
| `43_236` | Strutture sanitarie per l'assistenza di base - serie interrotte | `DCIS_ASSBASE` |
| `43_237` | Strutture sanitarie distrettuali - serie interrotte | `DCIS_STRSANDISTR` |
| `43_283` | Dimissioni ospedaliere per disturbi psichici rispetto al luogo di residenza | `DCIS_OSPDISTPSICHRES` |
| `43_284` | Dimissioni per disturbi psichici rispetto al luogo di dimissione | `DCIS_OSPDISTPSICHRIC` |
| `43_339` | Dimissioni per acuti e per cittadinanza del paziente | `DCIS_OSPSTRA` |
| `43_495` | Istituti di cura - serie interrotte | `DCIS_OSPEDSSN` |
| `43_967` | Istituti di cura | `DCIS_OSPED` |
| `43_973` | Personale sanitario | `DCIS_PERS_SANIT` |
| `43_98` | Visite mediche ed accertamenti diagnostici | `DCIS_RSERVSAN` |
| `DF_TEST_DCIS_ABORTISPONTL` | DF TEST IT | `TEST_DCIS_ABORTISPONTL` |

#### Assistenza e previdenza

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `46_812` | Pensionati | `DCAR_PENSIONATI2` |
| `46_813` | Pensioni | `DCAR_PENSIONI2` |
| `47_1219` | Interventi e servizi sociali di regioni e province | `DCIS_SPESESERSOC1_RP` |
| `47_850` | Servizi socio-educativi per la prima infanzia | `DCIS_SERVSOCEDU1` |
| `47_940` | Interventi e servizi sociali dei comuni | `DCIS_SPESESERSOC1` |
| `49_23` | Presidi residenziali socio-assistenziali (serie interrotte) | `DCIS_POSTILETTOPRESIDI` |
| `49_37` | Presidi residenziali socio-assistenziali e socio-sanitari | `DCIS_PRESIDI1` |
| `49_62` | Ospiti dei presidi residenziali socio-assistenziali e socio-sanitari | `DCIS_OSPITIPRESIDI1` |

#### Cultura, comunicazione, viaggi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_130` | Internet: accesso e tipo di utilizzo | `DCCV_ICT` |
| `60_195` | Musei ed istituzioni similari | `DCIS_MUSVIS` |
| `60_3` | Archivi di stato | `DCIS_ARCHIVIST` |
| `60_41` | Biblioteche pubbliche statali | `DCIS_BIBLIOT` |
| `60_50` | I Cittadini e il tempo libero - Persone | `DCCV_CTL_PERSONE` |
| `61_69` | Opere librarie pubblicate | `DCIS_PUBBLICATE3` |
| `68_1220` | Viaggi e loro organizzazione | `DCCV_VIAGGI_ORG` |
| `68_1221` | Viaggi per motivo | `DCCV_VIAGGI_CAPI_2` |
| `68_161` | Persone andate e non andate in vacanza | `DCCV_TURANN_NO_TURAN_CAPI` |
| `68_265` | Spesa per viaggi in alloggi a pagamento | `DCCV_VIAGGI_SPESE_CAPI` |
| `68_338` | Visite in giornata (escursioni) | `DCCV_ESC_CAPI` |
| `68_356` | Persone che hanno viaggiato | `DCCV_TURISTI_CAPI` |
| `68_357` | Pernottamenti in viaggio | `DCCV_TURNOT_CAPI` |
| `68_359` | Viaggi per caratteristiche del viaggiatore | `DCCV_VIAGGI_RES` |
| `68_365` | Viaggi per motivo del viaggio | `DCCV_VIAGGI` |
| `68_370` | Persone che non hanno viaggiato per vacanza (dati trimestrali) | `DCCV_NON_TURISTI` |
| `68_371` | Persone che hanno viaggiato (dati trimestrali) | `DCCV_TURISTI` |
| `68_380` | Viaggi per caratteristiche del viaggio | `DCCV_VIAGGI_CHARACT` |
| `68_381` | Pernottamenti in viaggio | `DCCV_TURNOT` |
| `68_697` | Viaggi per motivo | `DCCV_VIAGGI_CAPI` |
| `68_698` | Viaggi e loro caratteristiche | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_699` | Viaggi per caratteristiche del viaggiatore | `DCCV_VIAGGI_RES_CAPI` |
| `68_702` | Viaggi e pernottamenti - Serie ricostruite 1997-2013 | `DCCV_TUR_RIC_CAPI` |

#### Giustizia e sicurezza

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `72_155` | Procedimenti civili | `DCAR_NUM_PROC_CIV` |
| `72_158` | Procedimenti civili - lavoro, previdenza e assistenza obbligatorie | `DCAR_PROC_CIV` |
| `73_1071` | Persone indagate presso le procure - adulti | `DCCV_IMPUTATI_A` |
| `73_1072` | Persone indagate presso le procure - minori | `DCCV_IMPUTATI_M` |
| `73_1187` | Altri delitti denunciati dalle forze di polizia all'autorità giudiziaria | `DCCV_ALTRIDELPS` |
| `73_160` | Procedimenti penali | `DCAR_NUM_PROC_PEN` |
| `73_173` | Detenuti adulti presenti nelle carceri italiane | `DCCV_DETENUTI` |
| `73_230` | Autori e vittime dei delitti denunciati dalle forze di polizia all' autorità giudiziaria | `DCCV_AUTVITTPS` |
| `73_342` | Segnalazioni relative a persone denunciate e arrestate o fermate dalle forze di polizia | `DCCV_SEGNALAZPS` |
| `73_436` | Procedimenti e reati al momento della decisione del PM - minori | `DCCV_PROCEEDCRIME_M` |
| `73_440` | Procedimenti e reati al momento della decisione del PM - adulti | `DCCV_PROCEEDCRIME_A` |
| `73_58` | Condannati con sentenza irrevocabile - Caratteristiche delle sentenze | `DCCV_CONDCRIM1` |
| `73_59` | Condannati con sentenza irrevocabile - Caratteristiche demografiche | `DCCV_CONDGEO1` |
| `73_67` | Delitti denunciati dalle forze di polizia all'autorità giudiziaria | `DCCV_DELITTIPS` |
| `74_171` | Procedimenti di giustizia amministrativa | `DCAR_PROC_AMM` |
| `74_172` | Decisioni di giustizia amministrativa | `DCAR_DEC_AMM` |
| `76_177` | Protesti | `DCAR_PROTESTI` |
| `77_47` | Atti notarili | `DCAR_ATT_NOTAR` |
| `77_68` | Convenzioni contenute negli atti notarili | `DCAR_CONV_ATT_NOT` |
| `78_1112` | Donne che hanno subito violenza - caratteristiche demografiche e abitudini | `DCCV_VIOL_CARAT` |
| `78_1121` | Vittime che si rivolgono al 1522 (numero antiviolenza e stalking) | `DCCV_1522_VITTIME` |
| `78_1161` | Opinioni su ruoli di genere e su violenza contro le donne – adulti | `DCCV_RUOLIGEN` |
| `78_1205` | Utenti del 1522 ( numero antiviolenza e stalking ) | `DCCV_1522UTENTI4` |
| `78_1260` | Centri antiviolenza | `DCCV_CAV1` |

#### Diffusione Report

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `CATCUBE` | Lista Cubi | `VIRTUALDSD` |
| `SEP_DF_CATDATAFLOW` | DB - Table CATDATAFLOW | `SEP_DSD_CATDATAFLOW` |
| `SEP_DF_VER_REF_AREA` | Verifica REF_AREA (dopo modifica query in DATASET SEP_DS_VER_REF_AREA) | `SEP_DSD_CATDATAFLOW` |

#### Caratteristiche del territorio

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BES_TERRIT` | Bes dei territori | `BES_TERRIT` |

### Popolazione e famiglie (`POP`): 553 dataflow

#### Popolazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `164_164_DF_DASH_DCIS_RICPOPRES2011_24` | Tutti i comuni | `DCIS_RICPOPRES2011` |
| `164_279_DF_DASH_DCIS_RICPOPRES1991_23` | Tutti i comuni | `DCIS_RICPOPRES1991` |
| `164_305_DF_DASH_DCIS_RICPOPRES2001_23` | Tutti i comuni | `DCIS_RICPOPRES2001` |
| `22_1201_DF_DCIS_SSCENT_1` | Popolazione semi-super centenaria (105 anni e più) | `DCIS_SSCENT` |
| `22_1240_DF_DCIS_POPITAESTBIL_1` | Popolazione italiana residente all'estero - bilancio | `DCIS_POPITAESTBIL` |
| `22_1262_DF_DCIS_POPITAEST_1` | Popolazione al 1° gennaio per regione italiana e Paese estero di iscrizione AIRE | `DCIS_POPITAEST` |
| `22_289_DF_DASH_DCIS_POPRES1_1` | Dashboard - Tutti i comuni | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_1` | Italia, regioni, province | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_10` | Friuli Venezia Giulia | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_11` | Emilia Romagna | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_12` | Toscana | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_13` | Umbria | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_14` | Marche | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_15` | Lazio | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_16` | Abruzzo | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_17` | Molise | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_18` | Campania | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_19` | Puglia | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_1_YOU` | Italia, regioni, province - Giovani | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_2` | Per fascia di età | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_20` | Basilicata | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_21` | Calabria | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_22` | Sicilia | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_23` | Sardegna | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_24` | Tutti i comuni per singola età | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_25` | Tutti i comuni per stato civile | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_26` | Tutti i comuni per singola età e stato civile | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_3B` | Piemonte | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_4` | Valle d'Aosta/Vallée d'Aoste | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_5` | Liguria | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_6` | Lombardia | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_7` | Provincia Autonoma Bolzano/Bozen | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_8` | Provincia Autonoma Trento | `DCIS_POPRES1` |
| `22_289_DF_DCIS_POPRES1_9` | Veneto | `DCIS_POPRES1` |
| `22_293_DF_DCIS_INDDEMOG1_1` | Indicatori demografici | `DCIS_INDDEMOG1` |
| `22_315_DF_DASH_DCIS_POPORESBIL1_24` | Tutti i comuni per singola età | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_1` | Dati annuali | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_10` | Friuli-Venezia Giulia | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_11` | Emilia-Romagna | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_12` | Toscana | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_13` | Umbria | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_14` | Marche | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_15` | Lazio | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_16` | Abruzzo | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_17` | Molise | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_18` | Campania | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_19` | Puglia | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_2` | Dati mensili | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_20` | Basilicata | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_21` | Calabria | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_22` | Sicilia | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_23` | Sardegna | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_24` | Tutti i comuni | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_3` | Piemonte | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_4` | Valle d'Aosta/Vallée d'Aoste | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_5` | Liguria | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_6` | Lombardia | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_7` | Provincia Autonoma Bolzano/Bozen | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_8` | Provincia Autonoma Trento | `DCIS_POPORESBIL1` |
| `22_315_DF_DCIS_POPORESBIL1_9` | Veneto | `DCIS_POPORESBIL1` |
| `DF_BULK_GLOSSARYDE` | Glossario Popolazione residente - bilancio | `VIRTUALDSD` |

#### Popolazione intercensuaria

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `164_164_DF_DCIS_RICPOPRES2011_1` | Italia, regioni, province | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_10` | Friuli-Venezia Giulia | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_11` | Emilia-Romagna | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_12` | Toscana | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_13` | Umbria | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_14` | Marche | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_15` | Lazio | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_16` | Abruzzo | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_17` | Molise | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_18` | Campania | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_19` | Puglia | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_2` | Bilancio demografico dal 21 ottobre 2001 al 31 dicembre 2018 | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_20` | Basilicata | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_21` | Calabria | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_22` | Sicilia | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_23` | Sardegna | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_24` | Tutti i comuni | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_3` | Piemonte | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_4` | Valle d'Aosta/Vallée d'Aoste | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_5` | Liguria | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_6` | Lombardia | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_7` | Provincia Autonoma Bolzano/Bozen | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_8` | Provincia Autonoma Trento | `DCIS_RICPOPRES2011` |
| `164_164_DF_DCIS_RICPOPRES2011_9` | Veneto | `DCIS_RICPOPRES2011` |
| `164_279_DF_DCIS_RICPOPRES1991_1` | Italia, regioni, province | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_10` | Emilia Romagna | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_11` | Toscana | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_12` | Umbria | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_13` | Marche | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_14` | Lazio | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_15` | Abruzzo | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_16` | Molise | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_17` | Campania | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_18` | Puglia | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_19` | Basilicata | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_2` | Piemonte | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_20` | Calabria | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_21` | Sicilia | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_22` | Sardegna | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_23` | Tutti i comuni | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_3` | Valle d'Aosta/Vallée d'Aoste | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_4` | Liguria | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_5` | Lombardia | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_6` | Provincia Autonoma Bolzano/Bozen | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_7` | Provincia Autonoma Trento | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_8` | Veneto | `DCIS_RICPOPRES1991` |
| `164_279_DF_DCIS_RICPOPRES1991_9` | Friuli-Venezia Giulia | `DCIS_RICPOPRES1991` |
| `164_305_DF_DCIS_RICPOPRES2001_1` | Italia, regioni, province | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_10` | Emilia Romagna | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_11` | Toscana | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_12` | Umbria | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_13` | Marche | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_14` | Lazio | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_15` | Abruzzo | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_16` | Molise | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_17` | Campania | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_18` | Puglia | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_19` | Basilicata | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_2` | Piemonte | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_20` | Calabria | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_21` | Sicilia | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_22` | Sardegna | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_23` | Tutti i comuni | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_24` | Bilancio demografico dal 20 ottobre 1991 al 21 ottobre 2001 | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_3` | Valle d'Aosta/Vallée d'Aoste | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_4` | Liguria | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_5` | Lombardia | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_6` | Provincia Autonoma Bolzano/Bozen | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_7` | Provincia Autonoma Trento | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_8` | Veneto | `DCIS_RICPOPRES2001` |
| `164_305_DF_DCIS_RICPOPRES2001_9` | Friuli-Venezia Giulia | `DCIS_RICPOPRES2001` |
| `164_346_DF_DCIS_RICPOPRES1971_1` | Ricostruzione intercensuaria della popolazione residente - Anni 1952-1971 | `DCIS_RICPOPRES1971` |
| `164_347_DF_DCIS_RICPOPRES1981_1` | Ricostruzione intercensuaria della popolazione residente - Anni 1972-1981 | `DCIS_RICPOPRES1981` |

#### Previsioni demografiche

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `165_1167_DF_DCIS_PREVFAM_1` | Popolazione residente che vive in famiglia per posizione familiare e classi quinquennali di età - Scenario mediano | `DCIS_PREVFAM` |
| `165_1167_DF_DCIS_PREVFAM_2` | Famiglie e numero medio di componenti familiari per tipologia familiare - Scenario mediano | `DCIS_PREVFAM` |
| `165_1245_DF_DCIS_PREVCOM_1` | Previsioni comunali: Popolazione residente per sesso e classi quinquennali di età - Scenario mediano | `DCIS_PREVCOM` |
| `165_1245_DF_DCIS_PREVCOM_2` | Previsioni comunali: Componenti del bilancio demografico - Scenario mediano | `DCIS_PREVCOM` |
| `165_1245_DF_DCIS_PREVCOM_3` | Previsioni comunali: Tassi generici del movimento demografico - Scenario mediano | `DCIS_PREVCOM` |
| `165_1245_DF_DCIS_PREVCOM_4` | Previsioni comunali: Principali indicatori strutturali - Scenario mediano | `DCIS_PREVCOM` |
| `165_1300_DF_DCIS_PREVFOL_1` | Previsioni forze di lavoro: Popolazione residente che vive in famiglia per sesso, condizione professionale e classi quinquennali di età – Scenario mediano | `DCIS_PREVFOL` |
| `165_1300_DF_DCIS_PREVFOL_2` | Previsioni forze di lavoro: Tassi di attività 15-64 anni e 15-74 anni per sesso e ripartizione territoriale – Scenario mediano | `DCIS_PREVFOL` |
| `165_889_DF_DCIS_PREVDEM1_1` | Popolazione al 1° gennaio | `DCIS_PREVDEM1` |
| `165_889_DF_DCIS_PREVDEM1_2` | Componenti del bilancio demografico | `DCIS_PREVDEM1` |
| `165_889_DF_DCIS_PREVDEM1_3` | Indicatori demografici | `DCIS_PREVDEM1` |

#### Matrimoni e unioni civili

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `24_1149_DF_DCIS_UNIONDEMO_1` | Sesso (%) | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_2` | Stato civile (%) | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_3` | Classe di età, stato civile e sesso | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_4` | Titolo di studio, stato civile e sesso | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_5` | Mese di costituzione e sesso | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_6` | Regime patrimoniale e titolo di studio | `DCIS_UNIONDEMO` |
| `24_1149_DF_DCIS_UNIONDEMO_7` | Uniti per età, anno di nascita e stato civile | `DCIS_UNIONDEMO` |
| `24_1150_DF_DCIS_UNIONIND_1` | Indicatori | `DCIS_UNIONIND` |
| `24_1150_DF_DCIS_UNIONIND_2` | Età media delle donne per stato civile | `DCIS_UNIONIND` |
| `24_1150_DF_DCIS_UNIONIND_3` | Età media degli uomini per stato civile | `DCIS_UNIONIND` |
| `24_1151_DF_DCIS_UNIONISOC_1` | Regime patrimoniale e posizione professionale | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_2` | Regime patrimoniale e condizione professionale | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_3` | Sesso e posizione professionale | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_4` | Sesso e condizione professionale | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_5` | Regione di nascita | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_6` | Regione di residenza | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_7` | Regione di nascita unito 2 e di residenza unito 1 | `DCIS_UNIONISOC` |
| `24_1151_DF_DCIS_UNIONISOC_8` | Regione di nascita unito 1 e di residenza unito 2 | `DCIS_UNIONISOC` |
| `24_1152_DF_DCIS_UNIONICIT_1` | Unioni civili per sesso e tipologia di coppia | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_2` | Unioni civili con almeno uno straniero per area di cittadinanza | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_3` | Unioni civili con almeno uno straniero per paese di cittadinanza | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_4` | Unioni civili di entrambi stranieri per paese di cittadinanza | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_5` | Unioni civili di entrambi stranieri per paese e confronto cittadinanza | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_6` | Unioni civili per tipologia di coppia e titolo di studio | `DCIS_UNIONICIT` |
| `24_1152_DF_DCIS_UNIONICIT_7` | Unioni civili per tipologia di coppia e stato civile | `DCIS_UNIONICIT` |
| `24_186_DF_DCIS_MATRDEMO_1` | Rito (%) | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_10` | Piemonte | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_11` | Valle d'Aosta/Vallée d'Aoste | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_12` | Liguria | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_13` | Lombardia | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_14` | Provincia Autonoma Bolzano/Bozen | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_15` | Provincia Autonoma Trento | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_16` | Veneto | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_17` | Friuli-Venezia Giulia | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_18` | Emilia-Romagna | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_19` | Toscana | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_2` | Stato civile (%) | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_20` | Umbria | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_21` | Marche | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_22` | Lazio | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_23` | Abruzzo | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_24` | Molise | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_25` | Campania | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_26` | Puglia | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_27` | Basilicata | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_28` | Calabria | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_29` | Sicilia | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_3` | Età e stato civile | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_30` | Sardegna | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_4` | Classi di età | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_5` | Rito, classe di età, stato civile | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_6` | Rito, titolo di studio, stato civile | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_7` | Rito, mese di celebrazione | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_8` | Regime patrimoniale e titolo di studio | `DCIS_MATRDEMO` |
| `24_186_DF_DCIS_MATRDEMO_9` | Tipo di comune e rito | `DCIS_MATRDEMO` |
| `24_386_DF_DCIS_MATRIMONI_SOC_1` | Settore economico, posizione professionale | `DCIS_MATRIMONI_SOC` |
| `24_386_DF_DCIS_MATRIMONI_SOC_2` | Regime patrimoniale e condizione professionale | `DCIS_MATRIMONI_SOC` |
| `24_386_DF_DCIS_MATRIMONI_SOC_3` | Regione di nascita | `DCIS_MATRIMONI_SOC` |
| `24_386_DF_DCIS_MATRIMONI_SOC_4` | Regione di residenza | `DCIS_MATRIMONI_SOC` |
| `24_386_DF_DCIS_MATRIMONI_SOC_5` | Regione di nascita della sposa e di residenza dello sposo | `DCIS_MATRIMONI_SOC` |
| `24_386_DF_DCIS_MATRIMONI_SOC_6` | Regione di nascita dello sposo e di residenza della sposa | `DCIS_MATRIMONI_SOC` |
| `24_446_DF_DCIS_MATRIMONICIT_1` | Matrimoni - Cittadinanza - Principali dati | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_2` | Matrimoni per tipologia di coppia | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_3` | Tipologia di coppia e area di cittadinanza | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_4` | Tipologia di coppia e paese di cittadinanza | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_5` | Matrimoni di sposi entrambi stranieri per cittadinanza | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_6` | Matrimoni di sposi entrambi stranieri per uguaglianza o meno della cittadinanza | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_7` | Tipologia di coppia e titolo di studio | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_8` | Primi o secondi matrimoni per tipologia di coppia | `DCIS_MATRIMONICIT` |
| `24_446_DF_DCIS_MATRIMONICIT_9` | Rito e tipologia di coppia | `DCIS_MATRIMONICIT` |
| `24_447_DF_DCIS_SPOSI_1` | Età, anno di nascita e stato civile | `DCIS_SPOSI` |
| `24_447_DF_DCIS_SPOSI_2` | Età e durata della vedovanza | `DCIS_SPOSI` |
| `24_447_DF_DCIS_SPOSI_3` | Età e durata del divorzio | `DCIS_SPOSI` |
| `24_447_DF_DCIS_SPOSI_4` | Rito, classe di età e titolo di studio | `DCIS_SPOSI` |
| `24_84_DF_DCIS_MATRIND_1` | Indicatori di nuzialità | `DCIS_MATRIND` |
| `24_84_DF_DCIS_MATRIND_2` | Età media degli sposi per stato civile | `DCIS_MATRIND` |
| `24_84_DF_DCIS_MATRIND_3` | Età media delle spose per stato civile | `DCIS_MATRIND` |
| `24_84_DF_DCIS_MATRIND_4` | Numeri indice | `DCIS_MATRIND` |

#### Natalità e fecondità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `25_1242_DF_DCCV_FERTINT1_1` | Persone 18-49 anni che hanno intenzione di avere un figlio | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_2` | Intenzione di avere figli entro tre anni | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_3` | Intenzione di avere figli entro tre anni per numero di figli avuti | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_4` | Intenzione di avere figli entro tre anni delle persone con lo stesso territorio di residenza | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_5` | Intenzione di avere figli in futuro | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_6` | Intenzione di avere figli in futuro per numero di figli avuti | `DCCV_FERTINT1` |
| `25_1242_DF_DCCV_FERTINT1_7` | Intenzione di avere figli in futuro delle persone con lo stesso territorio di residenza | `DCCV_FERTINT1` |
| `25_326_DF_DCIS_FECONDITA1_5` | Tasso di fecondità totale per anno di evento e cittadinanza della madre | `DCIS_FECONDITA1` |
| `25_326_DF_DCIS_FECONDITA1_6` | Età media delle madri al parto per anno di evento e cittadinanza della madre | `DCIS_FECONDITA1` |
| `25_326_DF_DCIS_FECONDITA1_7` | Tassi di fecondità specifici per età della madre, anno di evento e cittadinanza della madre (per mille donne) | `DCIS_FECONDITA1` |
| `25_326_DF_DCIS_FECONDITA1_8` | Età media dei padri alla nascita del figlio | `DCIS_FECONDITA1` |
| `25_74_DF_DCIS_NATI1_10` | Padre - Età e stato civile (capoluoghi prov.) | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_11` | Genitori - Età (capoluoghi prov.) | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_12` | Genitori - Stato civile (capoluoghi prov.) | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_13` | Stato civile di lei e di lui | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_14` | Età di lei e di lui | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_15` | Caratteristiche della madre | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_16` | Caratteristiche del padre | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_17` | Stime (capoluoghi prov.) | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_7` | Madre - Età e stato civile (capoluoghi prov.) | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_8` | Madre - Età e cittadinanza | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI1_9` | Madre - Età e anno di nascita | `DCIS_NATI1` |
| `25_74_DF_DCIS_NATI2_1` | Nati serie storica - prov. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_2` | Sesso e cittadinanza del nato - prov. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_3` | Continente di cittadinanza estera del nato - reg. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_4` | Macro area di cittadinanza estera del nato - reg. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_5` | Paese di cittadinanza estera del nato - reg. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_6` | Nati dentro e fuori dal matrimonio - prov. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_7` | Età e cittadinanza della madre - prov. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_8` | Cittadinanza dei genitori, classe di età dei genitori - prov. | `DCIS_NATI2` |
| `25_74_DF_DCIS_NATI2_9` | Cittadinanza dei genitori, stato civile dei genitori - prov. | `DCIS_NATI2` |
| `25_944_DF_DCIS_ARCH_FEC_10` | Età media al parto per coorte e ordine di nascita | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_11` | Tassi di fecondità specifci per età della madre, coorte e ordine di nascita (per mille donne) | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_5` | Principali indicatori | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_6` | Tasso di fecondità totale per anno di evento e ordine di nascita | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_7` | Età media al parto per anno di evento e ordine di nascita | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_8` | Tassi di fecondità specifici per età della madre, anno di evento e ordine di nascita (per mille donne) | `DCIS_ARCH_FEC` |
| `25_944_DF_DCIS_ARCH_FEC_9` | Tasso di fecondità totale per coorte e ordine di nascita | `DCIS_ARCH_FEC` |

#### Mortalità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `26_295_DF_DCIS_MORTALITA1_1` | Classi di età | `DCIS_MORTALITA1` |
| `26_295_DF_DCIS_MORTALITA1_2` | Singole età | `DCIS_MORTALITA1` |
| `26_29_DF_DCIS_DECESSI_1` | Indicatori sintetici | `DCIS_DECESSI` |
| `26_29_DF_DCIS_DECESSI_2` | Morti | `DCIS_DECESSI` |
| `26_29_DF_DCIS_DECESSI_3` | Quozienti specifici | `DCIS_DECESSI` |

#### Famiglie

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `272_1164_DF_DCCV_RELAZ_PARENT_1` | Relazioni di parentela per territorio | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_2` | Relazioni di parentela - sesso, età | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_3` | Persone per numero di nonni non conviventi per sesso e età | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_4` | Persone per numero di nonni non conviventi per territorio | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_5` | Prossimità abitativa per territorio | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_6` | Prossimità abitativa - sesso, età | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_7` | Frequenza dei contatti per territorio | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_8` | Tipo e frequenza dei contatti - sesso, età | `DCCV_RELAZ_PARENT` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_1` | Coppie con figli | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_10` | Ampiezza della famiglia | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_11` | Tipologie familiari | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_12` | Tipologie familiari - regioni e tipo comune | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_2` | Coppie con figli - reg. | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_3` | Coppie senza figli - reg. | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_4` | Monogenitori - sesso, età, stato civile | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_5` | Monogenitori - sesso, stato civile, ripartizioni | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_6` | Monogenitori - regioni e tipo di comune | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_7` | Monogenitori - numero ed età dei figli | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_8` | Persone sole - sesso, età, stato civile | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_9` | Persone sole - ripartizioni e tipo di comune | `DCCV_AVQ_FAMIGLIE` |
| `83_63_DF_DCCV_AVQ_PERSONE_120` | Giovani che vivono in famiglia | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_121` | Giovani che vivono in famiglia - reg. | `DCCV_AVQ_PERSONE` |

#### Separazioni e divorzi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `27_349_DF_DCIS_SEPARAZIND_1` | Procedimenti e separazioni | `DCIS_SEPARAZIND` |
| `27_349_DF_DCIS_SEPARAZIND_2` | Caratteristiche del matrimonio e della coppia | `DCIS_SEPARAZIND` |
| `27_349_DF_DCIS_SEPARAZIND_3` | Figli | `DCIS_SEPARAZIND` |
| `27_349_DF_DCIS_SEPARAZIND_4` | Provvedimenti economici | `DCIS_SEPARAZIND` |
| `27_349_DF_DCIS_SEPARAZIND_5` | Caratteristiche del matrimonio e della coppia - sintesi | `DCIS_SEPARAZIND` |
| `27_349_DF_DCIS_SEPARAZIND_6` | Separazioni - Indicatori per coppie miste | `DCIS_SEPARAZIND` |
| `27_355_DF_DCIS_DIVORZIND_1` | Procedimenti e divorzi | `DCIS_DIVORZIND` |
| `27_355_DF_DCIS_DIVORZIND_2` | Caratteristiche del matrimonio e della coppia | `DCIS_DIVORZIND` |
| `27_355_DF_DCIS_DIVORZIND_3` | Figli | `DCIS_DIVORZIND` |
| `27_355_DF_DCIS_DIVORZIND_4` | Provvedimenti economici | `DCIS_DIVORZIND` |
| `27_355_DF_DCIS_DIVORZIND_5` | Caratteristiche del matrimonio e della coppia | `DCIS_DIVORZIND` |
| `27_355_DF_DCIS_DIVORZIND_6` | Divorzi - Indicatori per coppie miste | `DCIS_DIVORZIND` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_1` | Separazioni - Caratteristiche demografiche 2008-2014 - Principali dati | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_2` | Regione di nascita | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_3` | Regione di residenza | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_4` | Età alla separazione - coniugi | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_5` | Età alla separazione - marito | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_6` | Età alla separazione - moglie | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_7` | Età al matrimonio e anno di matrimonio | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_8` | Età al matrimonio - marito | `DCIS_SEPARAZDEMCONG` |
| `27_384_DF_DCIS_SEPARAZDEMCONG_9` | Età al matrimonio - moglie | `DCIS_SEPARAZDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_1` | Divorzi - Caratteristiche demografiche 2008-2014 - Principali dati | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_2` | Regione di nascita | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_3` | Regione di residenza | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_4` | Età al divorzio - coniugi | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_5` | Età al divorzio - marito | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_6` | Età al divorzio - moglie | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_7` | Età al matrimonio e anno di matrimonio | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_8` | Età al matrimonio - marito | `DCIS_DIVORDEMCONG` |
| `27_385_DF_DCIS_DIVORDEMCONG_9` | Età al matrimonio - moglie | `DCIS_DIVORDEMCONG` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_1` | Separazioni - Caratteristiche demografiche - Principali dati | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_2` | Regione di nascita | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_3` | Regione di residenza | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_4` | Età alla separazione - coniugi | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_5` | Età alla separazione - marito | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_6` | Età alla separazione - moglie | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_7` | Età al matrimonio e anno di matrimonio | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_8` | Età al matrimonio - marito | `DCIS_SEPARAZDEMCONG1` |
| `27_467_DF_DCIS_SEPARAZDEMCONG1_9` | Età al matrimonio - moglie | `DCIS_SEPARAZDEMCONG1` |
| `27_468_DF_DCIS_SEPARAZSOC1_1` | Titolo di studio dei coniugi | `DCIS_SEPARAZSOC1` |
| `27_468_DF_DCIS_SEPARAZSOC1_2` | Titolo di studio del marito | `DCIS_SEPARAZSOC1` |
| `27_468_DF_DCIS_SEPARAZSOC1_3` | Titolo di studio della moglie | `DCIS_SEPARAZSOC1` |
| `27_468_DF_DCIS_SEPARAZSOC1_4` | Condizione professionale dei coniugi | `DCIS_SEPARAZSOC1` |
| `27_468_DF_DCIS_SEPARAZSOC1_5` | Posizione nella professione dei coniugi | `DCIS_SEPARAZSOC1` |
| `27_469_DF_DCIS_SEPARAZFIG1_1` | Separazioni - Caratteristiche e figli - Principali dati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_10` | Età e numero di figli affidati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_11` | Età dei figli affidati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_12` | Tipo di affidamento | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_13` | Numero di figli affidati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_2` | Tipo di separazione giudiziale | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_3` | Modalità di esaurimento e rito di celebrazione del matrimonio | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_4` | Durata del matrimonio | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_5` | Anno di matrimonio e numero di figli | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_6` | Anno di matrimonio e presenza di figli affidati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_7` | Presenza di figli affidati | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_8` | Anno di matrimonio | `DCIS_SEPARAZFIG1` |
| `27_469_DF_DCIS_SEPARAZFIG1_9` | Età dei figli affidati e tipo di affidamento | `DCIS_SEPARAZFIG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_1` | Divorzi - Caratteristiche demografiche - Principali dati | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_2` | Regione di nascita | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_3` | Regione di residenza | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_4` | Età al divorzio - coniugi | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_5` | Età al divorzio - marito | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_6` | Età al divorzio - moglie | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_7` | Età al matrimonio e anno di matrimonio | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_8` | Età al matrimonio - marito | `DCIS_DIVORDEMCONG1` |
| `27_470_DF_DCIS_DIVORDEMCONG1_9` | Età al matrimonio - moglie | `DCIS_DIVORDEMCONG1` |
| `27_474_DF_DCIS_SEPARAZIND1_1` | Procedimenti e separazioni | `DCIS_SEPARAZIND1` |
| `27_474_DF_DCIS_SEPARAZIND1_2` | Caratteristiche del matrimonio e della coppia | `DCIS_SEPARAZIND1` |
| `27_474_DF_DCIS_SEPARAZIND1_3` | Provvedimenti economici per il coniuge | `DCIS_SEPARAZIND1` |
| `27_474_DF_DCIS_SEPARAZIND1_4` | Provvedimenti economici per i figli | `DCIS_SEPARAZIND1` |
| `27_474_DF_DCIS_SEPARAZIND1_5` | Provvedimenti economici per i figli minori | `DCIS_SEPARAZIND1` |
| `27_474_DF_DCIS_SEPARAZIND1_6` | Assegnazione dell'abitazione | `DCIS_SEPARAZIND1` |
| `27_475_DF_DCIS_DIVSOC1_1` | Titolo di studio dei coniugi | `DCIS_DIVSOC1` |
| `27_475_DF_DCIS_DIVSOC1_2` | Titolo di studio del marito | `DCIS_DIVSOC1` |
| `27_475_DF_DCIS_DIVSOC1_3` | Titolo di studio della moglie | `DCIS_DIVSOC1` |
| `27_475_DF_DCIS_DIVSOC1_4` | Condizione professionale dei coniugi | `DCIS_DIVSOC1` |
| `27_475_DF_DCIS_DIVSOC1_5` | Posizione nella professione dei coniugi | `DCIS_DIVSOC1` |
| `27_731_DF_DCIS_SEPARAZFIG_1` | Separazioni - caratteristiche e figli minori affidati 2008-2014 - Principali dati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_10` | Età e numero di figli affidati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_11` | Età dei figli affidati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_12` | Tipo di affidamento | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_13` | Numero di figli affidati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_2` | Tipo di separazione giudiziale | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_3` | Modalità di esaurimento e rito di celebrazione del matrimonio | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_4` | Durata del matrimonio | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_5` | Anno di matrimonio e numero di figli | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_6` | Anno di matrimonio e presenza di figli affidati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_7` | Presenza di figli affidati | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_8` | Anno di matrimonio | `DCIS_SEPARAZFIG` |
| `27_731_DF_DCIS_SEPARAZFIG_9` | Età dei figli affidati e tipo di affidamento | `DCIS_SEPARAZFIG` |
| `27_748_DF_DCIS_SEPARAZSOC_1` | Titolo di studio dei coniugi | `DCIS_SEPARAZSOC` |
| `27_748_DF_DCIS_SEPARAZSOC_2` | Titolo di studio del marito | `DCIS_SEPARAZSOC` |
| `27_748_DF_DCIS_SEPARAZSOC_3` | Titolo di studio della moglie | `DCIS_SEPARAZSOC` |
| `27_748_DF_DCIS_SEPARAZSOC_4` | Condizione professionale dei coniugi | `DCIS_SEPARAZSOC` |
| `27_748_DF_DCIS_SEPARAZSOC_5` | Posizione nella professione dei coniugi | `DCIS_SEPARAZSOC` |
| `27_748_DF_DCIS_SEPARAZSOC_6` | Separazioni - Caratteristiche socio-professionali 2008-2014 - Principali dati | `DCIS_SEPARAZSOC` |
| `27_749_DF_DCIS_DIVSOC_1` | Titolo di studio dei coniugi | `DCIS_DIVSOC` |
| `27_749_DF_DCIS_DIVSOC_2` | Titolo di studio del marito | `DCIS_DIVSOC` |
| `27_749_DF_DCIS_DIVSOC_3` | Titolo di studio della moglie | `DCIS_DIVSOC` |
| `27_749_DF_DCIS_DIVSOC_4` | Condizione professionale dei coniugi | `DCIS_DIVSOC` |
| `27_749_DF_DCIS_DIVSOC_5` | Posizione nella professione dei coniugi | `DCIS_DIVSOC` |
| `27_749_DF_DCIS_DIVSOC_6` | Divorzi - Caratteristiche socio-professionali 2008-2014 - Principali dati | `DCIS_DIVSOC` |
| `27_814_DF_DCIS_DIVFIG_1` | Divorzi - Caratteristiche e figli minori affidati 2008-2014 - Principali dati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_10` | Coniuge che ha presentato la domanda di divorzio con rito giudiziale | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_11` | Anno di matrimonio | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_12` | Età dei figli affidati e tipo di affidamento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_13` | Età e numero di figli affidati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_14` | Età dei figli affidati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_15` | Tipo di affidamento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_16` | Numero di figli affidati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_2` | Rito di esaurimento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_3` | Periodo intercorso tra la separazione e l'iscrizione a ruolo del procedimento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_4` | Durata del matrimonio | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_5` | Anno di matrimonio e modalità di esaurimento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_6` | Modalità di esaurimento | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_7` | Anno di matrimonio e presenza di figli affidati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_8` | Figli affidati | `DCIS_DIVFIG` |
| `27_814_DF_DCIS_DIVFIG_9` | Anno di matrimonio e numero di figli | `DCIS_DIVFIG` |
| `27_945_DF_DCIS_DIVFIG1_1` | Rito di esaurimento e rito di celebrazione del matrimonio | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_10` | Età dei figli affidati e tipo di affidamento | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_11` | Età e numero di figli affidati | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_12` | Età dei figli affidati | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_13` | Tipo di affidamento | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_2` | Periodo intercorso tra la separazione e l'iscrizione a ruolo del procedimento | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_3` | Durata del matrimonio | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_4` | Anno e rito di celebrazione del matrimonio | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_5` | Anno di matrimonio e numero di figli | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_6` | Anno di matrimonio e presenza di figli affidati | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_7` | Presenza di figli affidati | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_8` | Coniuge che ha presentato la domanda di divorzio con rito giudiziale | `DCIS_DIVFIG1` |
| `27_945_DF_DCIS_DIVFIG1_9` | Anno di matrimonio | `DCIS_DIVFIG1` |
| `27_946_DF_DCIS_DIVFIG1_14` | Numero di figli affidati | `DCIS_DIVFIG1` |
| `27_946_DF_DCIS_DIVORZIND1_1` | Procedimenti e divorzi | `DCIS_DIVORZIND1` |
| `27_946_DF_DCIS_DIVORZIND1_2` | Caratteristiche del matrimonio e della coppia | `DCIS_DIVORZIND1` |
| `27_946_DF_DCIS_DIVORZIND1_3` | Provvedimenti economici per il coniuge | `DCIS_DIVORZIND1` |
| `27_946_DF_DCIS_DIVORZIND1_4` | Provvedimenti economici per i figli | `DCIS_DIVORZIND1` |
| `27_946_DF_DCIS_DIVORZIND1_5` | Provvedimenti economici per i figli minori | `DCIS_DIVORZIND1` |
| `27_946_DF_DCIS_DIVORZIND1_6` | Assegnazione dell'abitazione | `DCIS_DIVORZIND1` |
| `DF_BULK_DIVORCESSE` | Divorzi serie 1980-2007 | `VIRTUALDSD` |
| `DF_BULK_SEPARATION` | Separazioni serie 1980-2007 | `VIRTUALDSD` |

#### Migrazioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `28_185_DF_DCIS_MIGRAZIONI_1` | Migrazioni interne - Italiani e stranieri | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_2` | Immigrati - cittadinanza | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_3` | Immigrati - paesi di provenienza | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_4` | Immigrati - province di destinazione | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_5` | Emigrati - cittadinanza | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_6` | Emigrati - paesi di destinazione | `DCIS_MIGRAZIONI` |
| `28_185_DF_DCIS_MIGRAZIONI_7` | Emigrati - province di origine | `DCIS_MIGRAZIONI` |

#### Stranieri e immigrati

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `29_316_DF_DCIS_POPSTRBIL1_1` | Italia, regioni, province | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_10` | Emilia-Romagna | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_11` | Toscana | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_12` | Umbria | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_13` | Marche | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_14` | Lazio | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_15` | Abruzzo | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_16` | Molise | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_17` | Campania | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_18` | Puglia | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_19` | Basilicata | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_2` | Piemonte | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_20` | Calabria | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_21` | Sicilia | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_22` | Sardegna | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_23` | Tutti i comuni | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_3` | Valle d'Aosta/Vallée d'Aoste | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_4` | Liguria | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_5` | Lombardia | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_6` | Provincia Autonoma Bolzano/Bozen | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_7` | Provincia Autonoma Trento | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_8` | Veneto | `DCIS_POPSTRBIL1` |
| `29_316_DF_DCIS_POPSTRBIL1_9` | Friuli-Venezia Giulia | `DCIS_POPSTRBIL1` |
| `29_317_DF_DCIS_POPSTRCIT1_1` | Italia, regioni, province - Paese di cittadinanza | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_10` | Emilia-Romagna | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_11` | Toscana | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_12` | Umbria | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_13` | Marche | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_14` | Lazio | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_15` | Abruzzo | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_16` | Molise | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_17` | Campania | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_18` | Puglia | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_19` | Basilicata | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_2` | Piemonte | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_20` | Calabria | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_21` | Sicilia | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_22` | Sardegna | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_23` | Tutti i comuni | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_24` | Italia, regioni, province - Area geopolitica di cittadinanza | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_3` | Valle d'Aosta/Vallée d'Aoste | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_4` | Liguria | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_5` | Lombardia | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_6` | Provincia Autonoma Bolzano/Bozen | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_7` | Provincia Autonoma Trento | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_8` | Veneto | `DCIS_POPSTRCIT1` |
| `29_317_DF_DCIS_POPSTRCIT1_9` | Friuli-Venezia Giulia | `DCIS_POPSTRCIT1` |
| `29_348_DF_DCIS_PERMSOGG1_1` | Permessi di soggiorno dei cittadini non comunitari: sesso, tipo di permesso e cittadinanza | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_10` | Nuovi rilasci nell'anno: sesso, cittadinanza e classe di età | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_11` | Sesso, età, provincia | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_12` | Nuovi rilasci nell'anno: sesso, provincia, motivo del permesso e classe di età | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_2` | Permessi di soggiorno dei cittadini non comunitari: sesso, tipo di permesso e classe di età | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_3` | Permessi di soggiorno dei cittadini non comunitari: sesso, tipo di permesso e stato civile | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_4` | Permessi di soggiorno dei cittadini non comunitari: sesso, tipo di permesso e provincia | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_5` | Permessi di soggiorno dei cittadini non comunitari: sesso, provincia e cittadinanza | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_6` | Permessi di soggiorno dei cittadini non comunitari: sesso, provincia e classe di età | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_7` | Permessi di soggiorno dei cittadini non comunitari: sesso, provincia e stato civile | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_8` | Nuovi rilasci nell'anno: sesso, cittadinanza, provincia e motivo del permesso | `DCIS_PERMSOGG1` |
| `29_348_DF_DCIS_PERMSOGG1_9` | Nuovi rilasci nell'anno: sesso, cittadinanza e stato civile | `DCIS_PERMSOGG1` |
| `29_7_DF_DCIS_POPSTRRES1_1` | Italia, regioni, province | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_10` | Emilia-Romagna | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_11` | Toscana | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_12` | Umbria | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_13` | Marche | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_14` | Lazio | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_15` | Abruzzo | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_16` | Molise | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_17` | Campania | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_18` | Puglia | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_19` | Basilicata | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_2` | Piemonte | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_20` | Calabria | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_21` | Sicilia | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_22` | Sardegna | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_23` | Tutti i comuni | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_3` | Valle d'Aosta/Vallée d'Aoste | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_4` | Liguria | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_5` | Lombardia | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_6` | Provincia Autonoma Bolzano/Bozen | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_7` | Provincia Autonoma Trento | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_8` | Veneto | `DCIS_POPSTRRES1` |
| `29_7_DF_DCIS_POPSTRRES1_9` | Friuli-Venezia Giulia | `DCIS_POPSTRRES1` |
| `29_849_DF_DCIS_ACQCITIZ_1` | Modalità di acquisizione e classe di età | `DCIS_ACQCITIZ` |
| `29_849_DF_DCIS_ACQCITIZ_2` | Principali paesi di cittadinanza | `DCIS_ACQCITIZ` |
| `29_849_DF_DCIS_ACQCITIZ_3` | Modalità di acquisizione | `DCIS_ACQCITIZ` |
| `29_849_DF_DCIS_ACQCITIZ_4` | Sesso | `DCIS_ACQCITIZ` |
| `29_956_DF_DCIS_CV_STRA_1` | Cittadinanza ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_10` | Lingua madre | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_11` | Uso dell'italiano in famiglia e con amici, sesso ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_12` | Uso dell'italiano in famiglia e con amici, cittadinanza | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_13` | Uso dell'italiano in famiglia e con amici, presenza in Italia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_14` | Uso dell'italiano in famiglia e con amici, tipologia familiare | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_15` | Uso dell'italiano dei cittadini stranieri in coppia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_16` | Uso dell'italiano al lavoro, sesso ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_17` | Uso dell'italiano al lavoro e cittadinanza | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_18` | Eventi discriminatori dichiarati, sesso ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_19` | Eventi discriminatori dichiarati e cittadinanza | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_2` | Cittadinanza e presenza in Italia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_20` | Eventi discriminatori dichiarati e titolo di studio | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_21` | Eventi discriminatori dichiarati e tipologia familiare | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_22` | Eventi discriminatori dichiarati dagli stranieri in coppia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_23` | Soddisfazione per vita e lavoro, sesso ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_24` | Soddisfazione per vita e lavoro, cittadinanza | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_25` | Grado di soddisfazione, sesso ed età | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_26` | Grado di soddisfazione e cittadinanza | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_27` | Grado di soddisfazione e presenza in Italia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_28` | Grado di soddisfazione, titolo di studio e condizione occupazionale | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_29` | Grado di soddisfazione e tipologia familiare | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_3` | Sesso e presenza in Italia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_30` | Grado di soddisfazione dei cittadini stranieri in coppia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_31` | Grado di soddisfazione ed eventi discriminatori dichiarati | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_4` | Sesso e titolo di studio | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_5` | Tipologia familiare, cittadinanza e sesso | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_6` | Tipologia familiare e presenza in Italia | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_7` | Famiglie con stranieri | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_8` | Coppie con stranieri | `DCIS_CV_STRA` |
| `29_956_DF_DCIS_CV_STRA_9` | Età media degli stranieri in coppia | `DCIS_CV_STRA` |
| `DF_BULK_GLOSSARYST` | Glossario Stranieri residenti - Bilancio | `VIRTUALDSD` |

### Lavoro e retribuzioni (`Z0500LAB`): 534 dataflow

#### Occupazione dipendente e retribuzioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `149_319_DF_DCSC_RETRCONTR1T_1` | Tensioni contrattuale - indicatori (base 2015) | `DCSC_RETRCONTR1T` |
| `149_319_DF_DCSC_RETRCONTR1T_2` | Indicatori (base 2010) | `DCSC_RETRCONTR1T` |
| `149_319_DF_DCSC_RETRCONTR1T_3` | Indicatori (base 2005) | `DCSC_RETRCONTR1T` |
| `149_319_DF_DCSC_RETRCONTR1T_4` | Tensione contrattuale - indicatori (base 2021) | `DCSC_RETRCONTR1T` |
| `149_327_DF_DCSC_RETRCONTR1O_1` | Orario contrattuale, ferie e altre riduzioni orarie - dipendenti a tempo pieno | `DCSC_RETRCONTR1O` |
| `149_577_DF_DCSC_OROS_1_1` | Posizioni lavorative alle dipendenze (base 2015) | `DCSC_OROS_1` |
| `149_577_DF_DCSC_OROS_1_2` | Posizioni lavorative alle dipendenze (base 2010) | `DCSC_OROS_1` |
| `149_577_DF_DCSC_OROS_1_3` | Posizioni lavorative alle dipendenze (base 2021) | `DCSC_OROS_1` |
| `154_373_DF_DCSC_COSTLAVULAOROS_1_1` | Costo del lavoro per Ula (base 2015) | `DCSC_COSTLAVULAOROS_1` |
| `154_373_DF_DCSC_COSTLAVULAOROS_1_2` | Costo del lavoro per Ula (base 2010) | `DCSC_COSTLAVULAOROS_1` |
| `154_373_DF_DCSC_COSTLAVULAOROS_1_3` | Costo del lavoro per Ula (base 2005) | `DCSC_COSTLAVULAOROS_1` |
| `154_373_DF_DCSC_COSTLAVULAOROS_1_7` | Costo del lavoro per Ula (base 2021) | `DCSC_COSTLAVULAOROS_1` |
| `154_373_DF_DCSC_COSTLAVULAOROS_1_8` | Contributi sociali per Ula (base 2021) | `DCSC_COSTLAVULAOROS_1` |
| `155_274_DF_DCSC_RETRCASSCOMPPA_1` | Retribuzioni contrattuali nella PA (base 2015) | `DCSC_RETRCASSCOMPPA` |
| `155_274_DF_DCSC_RETRCASSCOMPPA_2` | Retribuzioni nella PA (base 2010) | `DCSC_RETRCASSCOMPPA` |
| `155_274_DF_DCSC_RETRCASSCOMPPA_3` | Retribuzioni nella PA (base 2005) | `DCSC_RETRCASSCOMPPA` |
| `155_274_DF_DCSC_RETRCASSCOMPPA_4` | Retribuzioni contrattuali nella PA (base 2021) | `DCSC_RETRCASSCOMPPA` |
| `155_318_DF_DCSC_RETRCONTR1C_1` | Retribuzioni contrattuali (base 2015) | `DCSC_RETRCONTR1C` |
| `155_318_DF_DCSC_RETRCONTR1C_2` | Retribuzioni contrattuali (base 2010) | `DCSC_RETRCONTR1C` |
| `155_318_DF_DCSC_RETRCONTR1C_3` | Retribuzioni contrattuali (base 2005) | `DCSC_RETRCONTR1C` |
| `155_318_DF_DCSC_RETRCONTR1C_4` | Retribuzioni contrattuali (base 2021) | `DCSC_RETRCONTR1C` |
| `155_358_DF_DCSC_RETRATECO1_1` | Retribuzione oraria e per dipendente (base 2015) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_2` | Retribuzione di cassa per dipendente (base 2015) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_3` | Retribuzione oraria e per dipendente (base 2010) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_4` | Retribuzione di cassa per dipendente (base 2010) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_5` | Retribuzione oraria e per dipendente (base 2005) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_6` | Retribuzione di cassa per dipendente (base 2005) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_7` | Retribuzione oraria e per dipendente (base 2021) | `DCSC_RETRATECO1` |
| `155_358_DF_DCSC_RETRATECO1_8` | Retribuzione di cassa per dipendente (base 2021) | `DCSC_RETRATECO1` |
| `155_374_DF_DCSC_RETRULAOROS_1_1` | Retribuzioni per Ula (base 2015) | `DCSC_RETRULAOROS_1` |
| `155_374_DF_DCSC_RETRULAOROS_1_2` | Retribuzioni per Ula (base 2010) | `DCSC_RETRULAOROS_1` |
| `155_374_DF_DCSC_RETRULAOROS_1_3` | Retribuzioni per Ula (base 2005) | `DCSC_RETRULAOROS_1` |
| `155_374_DF_DCSC_RETRULAOROS_1_4` | Retribuzioni per Ula (base 2021) | `DCSC_RETRULAOROS_1` |
| `533_957_DF_DCSC_RACLI_1` | Classe di età | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_10` | Paese di nascita - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_11` | Titolo di studio - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_12` | Tipo di contratto - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_13` | Regime orario - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_14` | Classe di dipendenti - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_15` | Qualifica contrattuale- prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_16` | Giorni retribuiti - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_17` | Sesso - 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_18` | Classe di eta- 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_19` | Paese di nascita- 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_2` | Retribuzione oraria per paese di nascita | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_20` | Titolo di studio - 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_21` | Tipo di contratto- 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_22` | Regime orario- 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_23` | Classe di dipendenti - 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_24` | Qualifica contrattuale - 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_25` | Giorni retribuiti - 2 digit | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_3` | Titolo di studio | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_4` | Tipo di contratto | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_5` | Retribuzione oraria per regime orario | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_6` | Retribuzione oraria per classe di dipendenti | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_7` | Retribuzione oraria per giorni retribuiti | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_8` | Sesso - prov | `DCSC_RACLI` |
| `533_957_DF_DCSC_RACLI_9` | Classe di età - prov | `DCSC_RACLI` |
| `534_1037_DF_DCSC_ORE10_2_1` | Monte ore lavorate (base 2015) | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_2` | Ore lavorate per dipendente (base 2015) | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_3` | Ore di straordinario e di Cig | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_4` | Monte ore lavorate (base 2010) - 10 e più dipendenti | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_5` | Ore lavorate per dipendente (base 2010) - 10 e più dipendenti | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_6` | Ore lavorate per dipendente (base 2005) - 10 e più dipendenti | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_7` | Monte ore lavorate (base 2021) | `DCSC_ORE10_2` |
| `534_1037_DF_DCSC_ORE10_2_8` | Ore lavorate per dipendente (base 2021) | `DCSC_ORE10_2` |
| `534_1038_DF_DCSC_POSTIVAC_2_1` | Posti vacanti - Imprese con dipendenti | `DCSC_POSTIVAC_2` |
| `534_49_DF_DCSC_GI_ORE_1` | Ore lavorate per dipendente (base 2015) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_10` | Ore di sciopero (base 2010) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_11` | Ore lavorate per dipendente (base 2005) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_12` | Ore di straordinario e Cig (base 2005) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_13` | Ore di sciopero (base 2005) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_14` | Ore lavorate per dipendente (base 2021) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_15` | Ore di straordinario e Cig (base 2021) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_16` | Ore di sciopero (base 2021) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_2` | Ore di straordinario e Cig (base 2015) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_3` | Ore di sciopero (base 2015) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_4` | Ore lavorate per dipendente - Ateco 3 cifre (base 2015) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_5` | Ore di straordinario e Cig - Ateco 3 cifre (base 2015) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_6` | Ore lavorate per dipendente (base 2010) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_7` | Ore lavorate per dipendente - Ateco 3 cifre (base 2010) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_8` | Ore di straordinario e Cig (base 2010) | `DCSC_GI_ORE` |
| `534_49_DF_DCSC_GI_ORE_9` | Ore di straordinario e Cig - Ateco 3 cifre (base 2010) | `DCSC_GI_ORE` |
| `534_50_DF_DCSC_GI_OCC_1` | Dipendenti (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_10` | Quota part time - Ateco 2 cifre (base 2010) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_11` | Tassi di ingresso e di uscita (base 2010) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_12` | Tassi di ingresso e di uscita - Ateco 3 cifre (base 2010) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_13` | Dipendenti (base 2005) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_14` | Quota part time (base 2005) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_15` | Tassi di ingresso e di uscita (base 2005) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_16` | Dipendenti (base 2021) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_17` | Quota part time (base 2021) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_18` | Tassi di ingresso e di uscita (base 2021) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_2` | Quota part time (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_3` | Tassi di ingresso e di uscita (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_4` | Dipendenti - Ateco 3 cifre (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_5` | Quota part time - Ateco 2 cifre (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_6` | Tassi di ingresso e di uscita - Ateco 3 cifre (base 2015) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_7` | Dipendenti (base 2010) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_8` | Dipendenti - Ateco 3 cifre (base 2010) | `DCSC_GI_OCC` |
| `534_50_DF_DCSC_GI_OCC_9` | Quota part time (base 2010) | `DCSC_GI_OCC` |
| `535_194_DF_DCSC_GI_RE_1` | Dati grezzi (base 2015) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_10` | Dati destagionalizzati (base 2021) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_2` | Dati grezzi - Ateco 3 cifre (base 2015) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_3` | Dati destagionalizzati (base 2015) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_4` | Dati grezzi (base 2010) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_5` | Dati grezzi - Ateco 3 cifre (base 2010) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_6` | Dati destagionalizzati (base 2010) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_7` | Dati grezzi (base 2005) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_8` | Dati destagionalizzati (base 2005) | `DCSC_GI_RE` |
| `535_194_DF_DCSC_GI_RE_9` | Dati grezzi (base 2021) | `DCSC_GI_RE` |
| `536_193_DF_DCSC_GI_COS_1` | Dati grezzi (base 2015) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_10` | Dati destagionalizzati (base 2021) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_2` | Dati grezzi - Ateco 3 cifre (base 2015) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_3` | Dati destagionalizzati (base 2015) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_4` | Dati grezzi (base 2010) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_5` | Dati grezzi - Ateco 3 cifre (base 2010) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_6` | Dati destagionalizzati (base 2010) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_7` | Dati grezzi (base 2005) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_8` | Dati destagionalizzati (base 2005) | `DCSC_GI_COS` |
| `536_193_DF_DCSC_GI_COS_9` | Dati grezzi (base 2021) | `DCSC_GI_COS` |
| `536_278_DF_DCSC_COSTLAVSTRUT_1_1` | Imprese ed enti pubblici con almeno 10 dipendenti - edizione 2008 | `DCSC_COSTLAVSTRUT_1` |
| `536_279_DF_DCSC_COSTLAVSTRUT_2_1` | Imprese ed enti pubblici con almeno 10 dipendenti | `DCSC_COSTLAVSTRUT_1` |
| `DF_BULK_HOURLYWAGE` | Retribuzione oraria e per dipendente (base 2000) | `VIRTUALDSD` |
| `DF_BULK_WAGESACCOR` | Retribuzioni contrattuali (base 2000) | `VIRTUALDSD` |

#### Offerta di lavoro

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `150_105_DF_DCCV_ORELAVMED_UNT2020_1` | Numero di ore medie settimanali effettivamente lavorate pro-capite - livello ripartizionale | `DCCV_ORELAVMED_UNT2020` |
| `150_105_DF_DCCV_ORELAVMED_UNT2020_2` | Numero di occupati per ore settimanali effettivamente lavorate - livello ripartizionale | `DCCV_ORELAVMED_UNT2020` |
| `150_1168_DF_DCCV_TAXOCCUMENS1_UNT2020_1` | Tasso di occupazione - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXOCCUMENS1_UNT2020` |
| `150_1169_DF_DCCV_FORZLVMENS1_UNT2020_1` | Forze lavoro - dati mensili - regolamento precedente (fino al 2020) | `DCCV_FORZLVMENS1_UNT2020` |
| `150_1170_DF_DCCV_OCCUPATIMENS1_UNT2020_1` | Posizione professionale, carattere occupazione | `DCCV_OCCUPATIMENS1_UNT2020` |
| `150_1170_DF_DCCV_OCCUPATIMENS1_UNT2020_2` | Sesso, età | `DCCV_OCCUPATIMENS1_UNT2020` |
| `150_1171_DF_DCCV_TAXATVTMENS1_UNT2020_1` | Tasso di attività - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXATVTMENS1_UNT2020` |
| `150_1172_DF_DCCV_TAXATVTDE1_UNT2020_1` | Sesso, età | `DCCV_TAXATVTDE1_UNT2020` |
| `150_1172_DF_DCCV_TAXATVTDE1_UNT2020_2` | Ripartizioni | `DCCV_TAXATVTDE1_UNT2020` |
| `150_1173_DF_DCCV_FORZLVDE1_UNT2020_1` | Sesso, età | `DCCV_FORZLVDE1_UNT2020` |
| `150_1173_DF_DCCV_FORZLVDE1_UNT2020_2` | Ripartizioni | `DCCV_FORZLVDE1_UNT2020` |
| `150_1174_DF_DCCV_OCCUPATITDE1_UNT2020_1` | Posizione professionale, carattere occupazione | `DCCV_OCCUPATITDE1_UNT2020` |
| `150_1174_DF_DCCV_OCCUPATITDE1_UNT2020_2` | Macrosettori economici | `DCCV_OCCUPATITDE1_UNT2020` |
| `150_1174_DF_DCCV_OCCUPATITDE1_UNT2020_3` | Sesso, età | `DCCV_OCCUPATITDE1_UNT2020` |
| `150_1174_DF_DCCV_OCCUPATITDE1_UNT2020_4` | Ripartizioni | `DCCV_OCCUPATITDE1_UNT2020` |
| `150_1175_DF_DCCV_TAXOCCUDE1_UNT2020_1` | Sesso, età | `DCCV_TAXOCCUDE1_UNT2020` |
| `150_1175_DF_DCCV_TAXOCCUDE1_UNT2020_2` | Ripartizioni | `DCCV_TAXOCCUDE1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_1` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Titolo di studio, cittadinanza, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_10` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 (dettaglio) - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_11` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - profilo professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_12` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - dipendenti, carattere occupazione, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_13` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 - posizione professionale, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_14` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 - posizione professionale, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_15` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 - posizione professionale, tempo pieno/parziale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_16` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 (dettaglio) - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_17` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 - profilo professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_18` | Ateco 2002 - dipendenti, carattere occupazione, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_19` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002, Ateco 2007 (2008-2010) | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_2` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Profilo professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_20` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Professione 2011 (dettaglio) | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_21` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Professione 2011, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_22` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Professione 2001 (dettaglio) | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_23` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Professione 2001, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_24` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_25` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Titolo di studio | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_26` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Posizione professionale, tempo pieno/parziale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_27` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - posizione professionale - trimestrali | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_28` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dipendenti - carattere occupazione | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_29` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Sesso | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_3` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Tempo pieno/parziale, posizione professionale, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_30` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_31` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_32` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal I 1977 - età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_33` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal I 1977 - titolo di studio | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_34` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal I 1977 - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_35` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal IV 1992 - dettaglio età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_36` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal IV 1992 - titolo di studio, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_37` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal IV 1992 - posizione professionale, carattere occupazione | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_38` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal IV 1992 - tempo pieno/parziale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_39` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dal IV 1992 - dati regionali | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_4` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Tempo pieno/parziale, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_40` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 (dal I 1977-2010) - posizione professionale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_41` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 (dal IV 1992-2010) - posizione professionale, carattere occupazione | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_42` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 (dal IV 1992-2010) - tempo pieno/parziale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_43` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2002 (dal IV 1992-2010) - dati regionali | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_5` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dipendenti a tempo determinato/indeterminato, tempo pieno/parziale, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_6` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Dipendenti a tempo determinato/indeterminato, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_7` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - posizione professionale, età | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_8` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - posizione professionale, cittadinanza | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1188_DF_DCCV_OCCUPATIT1_UNT2020_9` | Occupati (migliaia) - regolamento precedente (fino al 2020)- Ateco 2007 - posizione professionale, tempo pieno/parziale | `DCCV_OCCUPATIT1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_1` | Titolo di studio, età | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_3` | Dati regionali | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_4` | Dati provinciali | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_5` | Since I 1977 - age | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_6` | Dal I 1977 - titolo di studio | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_7` | Dal IV 1992 - dettaglio età | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_8` | Dal IV 1992 - titolo di studio, età | `DCCV_TAXOCCU1_UNT2020` |
| `150_1189_DF_DCCV_TAXOCCU1_UNT2020_9` | Dal IV 1992 - dati regionali | `DCCV_TAXOCCU1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_1` | Titolo di studio, età | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_10` | Dal IV 1992 - titolo di studio, età | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_11` | Dal IV 1992 - dati regionali | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_3` | Dati regionali - sesso | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_4` | Dati regionali - età | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_5` | Dati regionali - titolo di studio | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_6` | Dati provinciali | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_7` | Dal I 1977 - età | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_8` | Dal I 1977 - titolo di studio | `DCCV_FORZLV1_UNT2020` |
| `150_1190_DF_DCCV_FORZLV1_UNT2020_9` | Dal IV 1992 - dettaglio età | `DCCV_FORZLV1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_1` | Titolo di studio, età | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_3` | Dati regionali | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_4` | Dati provinciali | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_5` | Dal I 1977 - età | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_6` | Dal I 1977 - titolo di studio | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_7` | Dal IV 1992 - dettaglio età | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_8` | Dal IV 1992 - Titolo di studio, età | `DCCV_TAXATVT1_UNT2020` |
| `150_1191_DF_DCCV_TAXATVT1_UNT2020_9` | Dal IV 1992 - dati regionali | `DCCV_TAXATVT1_UNT2020` |
| `150_872_DF_DCCV_TAXOCCUMENS1_1` | Tasso di occupazione - dati mensili | `DCCV_TAXOCCUMENS1` |
| `150_873_DF_DCCV_FORZLVMENS1_1` | Forze lavoro - dati mensili | `DCCV_FORZLVMENS1` |
| `150_875_DF_DCCV_OCCUPATIMENS1_1` | Posizione professionale, carattere occupazione | `DCCV_OCCUPATIMENS1` |
| `150_875_DF_DCCV_OCCUPATIMENS1_2` | Sesso, età | `DCCV_OCCUPATIMENS1` |
| `150_876_DF_DCCV_TAXATVTMENS1_1` | Tasso di attività - dati mensili | `DCCV_TAXATVTMENS1` |
| `150_880_DF_DCCV_TAXATVTDE1_1` | Sesso, età | `DCCV_TAXATVTDE1` |
| `150_880_DF_DCCV_TAXATVTDE1_2` | Ripartizioni | `DCCV_TAXATVTDE1` |
| `150_881_DF_DCCV_FORZLVDE1_1` | Sesso, età | `DCCV_FORZLVDE1` |
| `150_881_DF_DCCV_FORZLVDE1_2` | Ripartizioni | `DCCV_FORZLVDE1` |
| `150_882_DF_DCCV_OCCUPATITDE1_1` | Posizione professionale, carattere occupazione | `DCCV_OCCUPATITDE1` |
| `150_882_DF_DCCV_OCCUPATITDE1_2` | Macrosettori economici | `DCCV_OCCUPATITDE1` |
| `150_882_DF_DCCV_OCCUPATITDE1_3` | Sesso, età | `DCCV_OCCUPATITDE1` |
| `150_882_DF_DCCV_OCCUPATITDE1_4` | Ripartizioni | `DCCV_OCCUPATITDE1` |
| `150_883_DF_DCCV_TAXOCCUDE1_1` | Sesso, età | `DCCV_TAXOCCUDE1` |
| `150_883_DF_DCCV_TAXOCCUDE1_2` | Ripartizioni | `DCCV_TAXOCCUDE1` |
| `150_908_DF_DCCV_FORZLV1_1` | Classe di età | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_2` | Titolo di studio, età | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_3` | Cittadinanza, titolo di studio, età | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_4` | Dati regionali - sesso | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_5` | Dati regionali - età | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_6` | Dati regionali - titolo di studio | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_7` | Dati provinciali | `DCCV_FORZLV1` |
| `150_908_DF_DCCV_FORZLV1_8` | Dal I 2004 - età | `DCCV_FORZLV1` |
| `150_915_DF_DCCV_TAXOCCU1_1` | Classe di età | `DCCV_TAXOCCU1` |
| `150_915_DF_DCCV_TAXOCCU1_2` | Titolo di studio, età | `DCCV_TAXOCCU1` |
| `150_915_DF_DCCV_TAXOCCU1_3` | Titolo di studio, cittadinanza, età | `DCCV_TAXOCCU1` |
| `150_915_DF_DCCV_TAXOCCU1_4` | Dati regionali | `DCCV_TAXOCCU1` |
| `150_915_DF_DCCV_TAXOCCU1_5` | Dati provinciali | `DCCV_TAXOCCU1` |
| `150_915_DF_DCCV_TAXOCCU1_6` | Dal I 2004 - età | `DCCV_TAXOCCU1` |
| `150_916_DF_DCCV_TAXATVT1_1` | Classe di età | `DCCV_TAXATVT1` |
| `150_916_DF_DCCV_TAXATVT1_2` | Titolo di studio, età | `DCCV_TAXATVT1` |
| `150_916_DF_DCCV_TAXATVT1_3` | Titolo di studio, cittadinanza | `DCCV_TAXATVT1` |
| `150_916_DF_DCCV_TAXATVT1_4` | Dati regionali | `DCCV_TAXATVT1` |
| `150_916_DF_DCCV_TAXATVT1_5` | Dati provinciali | `DCCV_TAXATVT1` |
| `150_916_DF_DCCV_TAXATVT1_6` | Dal I 2004 - età | `DCCV_TAXATVT1` |
| `150_938_DF_DCCV_OCCUPATIT1_1` | Occupati (migliaia) - Classe di età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_10` | Occupati (migliaia) - Ateco 2007 - posizione professionale, tempo pieno/parziale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_11` | Occupati (migliaia) - Ateco 2007 (dettaglio) - posizione professionale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_12` | Occupati (migliaia) - Ateco 2007 - profilo professionale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_13` | Occupati (migliaia) - Ateco 2007 - dipendenti, carattere occupazione, età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_14` | Occupati (migliaia) - Professione (dettaglio) | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_15` | Occupati (migliaia) - Professione, cittadinanza | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_16` | Occupati (migliaia) - Età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_17` | Occupati (migliaia) - Titolo di studio | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_18` | Occupati (migliaia) - Posizione professionale, tempo pieno/parziale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_19` | Occupati (migliaia) - Ateco 2007 - posizione professionale - trimestrali | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_2` | Occupati (migliaia) - Titolo di studio, cittadinanza, età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_20` | Occupati (migliaia) - Dipendenti - carattere occupazione | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_21` | Occupati (migliaia) - Sesso | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_22` | Occupati (migliaia) - Ateco 2007 | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_23` | Occupati (migliaia) - Posizione professionale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_24` | Occupati (migliaia) - Dal I 2004 - età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_25` | Occupati (migliaia) - Dal I 2004 - Ateco, posizione professionale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_26` | Occupati (migliaia) - Dal I 2004 - Ateco, dipendente e carattere occupazione | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_3` | Occupati (migliaia) - Profilo professionale | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_4` | Occupati (migliaia) - Tempo pieno/parziale, posizione professionale, età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_5` | Occupati (migliaia) - Tempo pieno/parziale, cittadinanza | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_6` | Occupati (migliaia) - Dipendenti a tempo determinato/indeterminato, tempo pieno/parziale, età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_7` | Occupati (migliaia) - Dipendenti a tempo determinato/indeterminato, cittadinanza | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_8` | Occupati (migliaia) - Ateco 2007 - posizione professionale, età | `DCCV_OCCUPATIT1` |
| `150_938_DF_DCCV_OCCUPATIT1_9` | Occupati (migliaia) - Ateco 2007 - posizione professionale, cittadinanza | `DCCV_OCCUPATIT1` |
| `151_1176_DF_DCCV_TAXDISOCCUMENS1_UNT2020` | Tasso di disoccupazione - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXDISOCCUMENS1_UNT2020` |
| `151_1177_DF_DCCV_DISOCCUPTMENS1_UNT20201` | Sesso, età | `DCCV_DISOCCUPTMENS1_UNT2020` |
| `151_1177_DF_DCCV_DISOCCUPTMENS1_UNT20202` | Incidenza dei disoccupati sulla popolazione | `DCCV_DISOCCUPTMENS1_UNT2020` |
| `151_1178_DF_DCCV_TAXDISOCCUDE1_UNT2020_1` | Sesso, età | `DCCV_TAXDISOCCUDE1_UNT2020` |
| `151_1178_DF_DCCV_TAXDISOCCUDE1_UNT2020_2` | Ripartizioni | `DCCV_TAXDISOCCUDE1_UNT2020` |
| `151_1179_DF_DCCV_DISOCCUPTDE1_UNT2020_1` | Sesso, età | `DCCV_DISOCCUPTDE1_UNT2020` |
| `151_1179_DF_DCCV_DISOCCUPTDE1_UNT2020_2` | Ripartizioni | `DCCV_DISOCCUPTDE1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_1` | Titolo di studio, età | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_10` | Dal IV 1992 - titolo di studio, età | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_11` | Dal IV 1992 - durata della disoccupazione | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_12` | Dal IV 1992 - dati regionali | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_2` | Cittadinanza | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_3` | Condizione professionale, disoccupazione di lunga durata | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_4` | Dati regionali - titolo di studio | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_5` | Dati regionali - condizione professionale | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_6` | Dati provinciali | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_7` | Dal I 1977 - età | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_8` | Dal I 1977 - titolo di studio | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1192_DF_DCCV_DISOCCUPT1_UNT2020_9` | Dal IV 1992 - dettaglio età | `DCCV_DISOCCUPT1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_1` | Titolo di studio, età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_10` | Dal IV 1992 - dettaglio età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_11` | Dal IV 1992 - titolo di studio, età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_12` | Dal IV 1992 - dati regionali, età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_13` | Dal IV 1992 - dati regionali, durata della disoccupazione | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_3` | Durata della disoccupazione | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_4` | Dati regionali - età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_5` | Dati regionali - titolo di studio | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_6` | Dati regionali - durata della disoccupazione | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_7` | Dati provinciali | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_8` | Dal I 1977 - età | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_1193_DF_DCCV_TAXDISOCCU1_UNT2020_9` | Dal I 1977 - titolo di studio | `DCCV_TAXDISOCCU1_UNT2020` |
| `151_874_DF_DCCV_TAXDISOCCUMENS1_1` | Tasso di disoccupazione - dati mensili | `DCCV_TAXDISOCCUMENS1` |
| `151_877_DF_DCCV_DISOCCUPTMENS1_1` | Sesso, età | `DCCV_DISOCCUPTMENS1` |
| `151_877_DF_DCCV_DISOCCUPTMENS1_2` | Incidenza dei disoccupati sulla popolazione | `DCCV_DISOCCUPTMENS1` |
| `151_884_DF_DCCV_TAXDISOCCUDE1_1` | Sesso, età | `DCCV_TAXDISOCCUDE1` |
| `151_884_DF_DCCV_TAXDISOCCUDE1_2` | Ripartizioni | `DCCV_TAXDISOCCUDE1` |
| `151_885_DF_DCCV_DISOCCUPTDE1_1` | Sesso, età | `DCCV_DISOCCUPTDE1` |
| `151_885_DF_DCCV_DISOCCUPTDE1_2` | Ripartizioni | `DCCV_DISOCCUPTDE1` |
| `151_914_DF_DCCV_TAXDISOCCU1_1` | Classe di età | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_2` | Titolo di studio, età | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_3` | Titolo di studio, cittadinanza | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_4` | Durata della disoccupazione | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_5` | Dati regionali - età | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_6` | Dati regionali - titolo di studio | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_7` | Dati regionali - durata della disoccupazione | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_8` | Dati provinciali | `DCCV_TAXDISOCCU1` |
| `151_914_DF_DCCV_TAXDISOCCU1_9` | Dal I 2004 - età | `DCCV_TAXDISOCCU1` |
| `151_929_DF_DCCV_DISOCCUPT1_1` | Classe di età | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_2` | Titolo di studio, età | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_3` | Cittadinanza | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_4` | Condizione professionale, disoccupazione di lunga durata | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_5` | Dati regionali - titolo di studio | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_6` | Dati regionali - condizione professionale | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_7` | Dati provinciali | `DCCV_DISOCCUPT1` |
| `151_929_DF_DCCV_DISOCCUPT1_8` | Dal I 2004 - età | `DCCV_DISOCCUPT1` |
| `152_1180_DF_DCCV_TAXINATTMENS1_UNT2020_1` | Tasso di inattività - dati mensili - regolamento precedente (fino al 2020) | `DCCV_TAXINATTMENS1_UNT2020` |
| `152_1181_DF_DCCV_INATTIVMENS1_UNT2020_1` | Inattivi - dati mensili - regolamento precedente (fino al 2020) | `DCCV_INATTIVMENS1_UNT2020` |
| `152_1182_DF_DCCV_TAXINATTDE1_UNT2020_1` | Sesso, età | `DCCV_TAXINATTDE1_UNT2020` |
| `152_1182_DF_DCCV_TAXINATTDE1_UNT2020_2` | Ripartizioni | `DCCV_TAXINATTDE1_UNT2020` |
| `152_1183_DF_DCCV_INATTIVDE1_UNT2020_1` | Sesso, età | `DCCV_INATTIVDE1_UNT2020` |
| `152_1183_DF_DCCV_INATTIVDE1_UNT2020_2` | Ripartizioni | `DCCV_INATTIVDE1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_1` | Titolo di studio, età | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_10` | Dal I 1977 - età | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_11` | Dal I 1977 - titolo di studio | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_12` | Dal IV 1992 - dettaglio età | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_13` | Dal IV 1992 - titolo di studio, età | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_14` | Dal IV 1992 - dati regionali | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_3` | Condizione professionale | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_4` | Motivo inattività | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_5` | Condizione dichiarata | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_6` | Dati regionali - età | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_7` | Dati regionali - titolo di studio | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_8` | Dati regionali - condizione professionale | `DCCV_INATTIV1_UNT2020` |
| `152_1185_DF_DCCV_INATTIV1_UNT2020_9` | Dati provinciali | `DCCV_INATTIV1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_1` | Titolo di studio, età | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_2` | Titolo di studio, cittadinanza | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_3` | Dati regionali | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_4` | Dati provinciali | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_5` | Dal I 1977 - età | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_6` | Dal I 1977 - titolo di studio | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_7` | Dal IV 1992 - dettaglio età | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_8` | Dal IV 1992 - titolo di studio, età | `DCCV_TAXINATT1_UNT2020` |
| `152_1196_DF_DCCV_TAXINATT1_UNT2020_9` | Dal IV 1992 - dati regionali | `DCCV_TAXINATT1_UNT2020` |
| `152_878_DF_DCCV_TAXINATTMENS1_1` | Tasso di inattività - dati mensili | `DCCV_TAXINATTMENS1` |
| `152_879_DF_DCCV_INATTIVMENS1_1` | Inattivi - dati mensili | `DCCV_INATTIVMENS1` |
| `152_886_DF_DCCV_TAXINATTDE1_1` | Sesso, età | `DCCV_TAXINATTDE1` |
| `152_886_DF_DCCV_TAXINATTDE1_2` | Ripartizioni | `DCCV_TAXINATTDE1` |
| `152_887_DF_DCCV_INATTIVDE1_1` | Sesso, età | `DCCV_INATTIVDE1` |
| `152_887_DF_DCCV_INATTIVDE1_2` | Ripartizioni | `DCCV_INATTIVDE1` |
| `152_913_DF_DCCV_TAXINATT1_1` | Classe di età | `DCCV_TAXINATT1` |
| `152_913_DF_DCCV_TAXINATT1_2` | Titolo di studio, età | `DCCV_TAXINATT1` |
| `152_913_DF_DCCV_TAXINATT1_3` | Titolo di studio, cittadinanza | `DCCV_TAXINATT1` |
| `152_913_DF_DCCV_TAXINATT1_4` | Dati regionali | `DCCV_TAXINATT1` |
| `152_913_DF_DCCV_TAXINATT1_5` | Dati provinciali | `DCCV_TAXINATT1` |
| `152_913_DF_DCCV_TAXINATT1_6` | Dal I 2004 - età | `DCCV_TAXINATT1` |
| `152_928_DF_DCCV_INATTIV1_1` | Classe di età | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_10` | Dati provinciali | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_11` | Dal I 2004 - età | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_2` | Titolo di studio, età | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_3` | Cittadinanza, età | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_4` | Condizione professionale | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_5` | Motivo inattività | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_6` | Condizione dichiarata | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_7` | Dati regionali - età | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_8` | Dati regionali - titolo di studio | `DCCV_INATTIV1` |
| `152_928_DF_DCCV_INATTIV1_9` | Dati regionali - condizione professionale | `DCCV_INATTIV1` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_1` | Forze lavoro potenziali - titolo di studio, età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_10` | Non cercano ma disponibili - titolo di studio, cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_11` | Non cercano ma disponibili - motivo principale della mancata ricerca | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_12` | Non cercano ma disponibili - cittadinanza, condizione dichiarata | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_13` | Non cercano ma disponibili - reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_14` | Non cercano ma disponibili (%) - età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_15` | Non cercano ma disponibili (%) - titolo di studio, cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_16` | Non cercano ma disponibili (%) - reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_17` | Cercano lavoro ma non immediatamente disponibili - sesso | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_18` | Cercano lavoro ma non immediatamente disponibili - età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_19` | Cercano lavoro ma non immediatamente disponibili - titolo di studio | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_2` | Forze lavoro potenziali - cittadinanza, condizione dichiarata | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_20` | Cercano lavoro ma non immediatamente disponibili - cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_21` | Cercano lavoro ma non immediatamente disponibili (%) - sesso | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_22` | Cercano lavoro ma non immediatamente disponibili (%) - età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_23` | Cercano lavoro ma non immediatamente disponibili (%) - titolo di studio | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_24` | Cercano lavoro ma non immediatamente disponibili (%) - cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_25` | Sottoccupati e part time involontario - età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_26` | Sottoccupati e part time involontario - titolo di studio, cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_27` | Sottoccupati e part time involontario - posizione professionale, settore economico di impiego (Ateco 2007) | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_28` | Sottoccupati e part time involontario - posizione professionale, settore economico di impiego (Ateco 2002) | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_29` | Sottoccupati e part time involontario (%) - età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_3` | Forze lavoro potenziali - reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_30` | Sottoccupati e part time involontario (%) - titolo di studio, cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_31` | Sottoccupati e part time involontario (%) - posizione professionale, settore economico di impiego (Ateco 2007) | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_32` | Sottoccupati e part time involontario (%) - posizione professionale, settore economico di impiego (Ateco 2002) | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_33` | Tasso di mancata partecipazione - titolo di studio, età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_34` | Tasso di mancata partecipazione - titolo di studio, cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_35` | Tasso di mancata partecipazione - età, reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_36` | Tasso di mancata partecipazione - titolo di studio, reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_37` | Tasso di mancata partecipazione - prov. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_4` | Forze lavoro potenziali - prov. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_5` | Forze lavoro potenziali (%) - titolo di studio, età | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_6` | Forze lavoro potenziali (%) - cittadinanza | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_7` | Forze lavoro potenziali (%) - reg. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_8` | Forze lavoro potenziali (%) - prov. | `DCCV_COMPL1_UNT2020` |
| `172_1197_DF_DCCV_COMPL1_UNT2020_9` | Non cercano ma disponibili - età | `DCCV_COMPL1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_1` | Condizione professionale europea, età | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_10` | Ruolo in famiglia (%) | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_11` | Dati regionali (%) | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_12` | Condizione professionale, età | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_13` | Condizione professionale, titolo di studio | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_14` | Condizione professionale, cittadinanza | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_15` | Condizione professionale, ruolo in famiglia | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_2` | Condizione professionale europea, titolo di studio | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_3` | Condizione professionale europea, cittadinanza | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_4` | Condizione professionale europea, ruolo in famiglia | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_5` | Cittadinanza, ruolo in famiglia | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_6` | Dati regionali | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_7` | Età (%) | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_8` | Titolo di studio (%) | `DCCV_NEET1_UNT2020` |
| `172_1198_DF_DCCV_NEET1_UNT2020_9` | Cittadinanza (%) | `DCCV_NEET1_UNT2020` |
| `172_926_DF_DCCV_COMPL1_1` | Forze lavoro potenziali - titolo di studio, età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_10` | Non cercano ma disponibili - condizione dichiarata | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_11` | Non cercano ma disponibili - reg. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_12` | Cercano lavoro ma non immediatamente disponibili - ripartizione territoriale | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_13` | Cercano lavoro ma non immediatamente disponibili - età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_14` | Cercano lavoro ma non immediatamente disponibili - titolo di studio | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_15` | Cercano lavoro ma non immediatamente disponibili -cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_16` | Part time involontario - età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_17` | Part time involontario - titolo di studio, cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_18` | Part time involontario - posizione professionale, settore economico di impiego (Ateco 2007) | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_19` | Sottoccupati - età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_2` | Forze lavoro potenziali - cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_20` | Sottoccupati - titolo di studio, cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_21` | Sottoccupati - posizione professionale, settore economico di impiego (Ateco 2007) | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_22` | Tasso di mancata partecipazione - titolo di studio, età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_23` | Tasso di mancata partecipazione - titolo di studio, cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_24` | Tasso di mancata partecipazione -età, reg. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_25` | Tasso di mancata partecipazione -titolo di studio, reg. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_26` | Tasso di mancata partecipazione -prov. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_3` | Forze lavoro potenziali - condizione dichiarata | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_4` | Forze lavoro potenziali - reg. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_5` | Forze lavoro potenziali - prov. | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_6` | Non cercano ma disponibili - età | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_7` | Non cercano ma disponibili - titolo di studio | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_8` | Non cercano ma disponibili -cittadinanza | `DCCV_COMPL1` |
| `172_926_DF_DCCV_COMPL1_9` | Non cercano ma disponibili - motivo principale della mancata ricerca | `DCCV_COMPL1` |
| `172_931_DF_DCCV_NEET1_1` | NEET (giovani non occupati e non in istruzione e formazione)- Condizione professionale europea, età | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_10` | Incidenza dei giovani Neet - Ruolo in famiglia (%) | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_11` | Incidenza dei giovani Neet - Dati regionali (%) | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_2` | NEET (giovani non occupati e non in istruzione e formazione) - Condizione professionale europea, titolo di studio | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_3` | NEET (giovani non occupati e non in istruzione e formazione)- Condizione professionele europea, cittadinanza | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_4` | NEET (giovani non occupati e non in istruzione e formazione) - Condizione professionale europea, ruolo in famiglia | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_5` | NEET (giovani non occupati e non in istruzione e formazione) - Cittadinanza, ruolo in famiglia | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_6` | NEET (giovani non occupati e non in istruzione e formazione) - Dati regionali | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_7` | Incidenza dei giovani Neet - Età (%) | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_8` | Incidenza dei giovani Neet - Titolo di studio (%) | `DCCV_NEET1` |
| `172_931_DF_DCCV_NEET1_9` | Incidenza dei giovani Neet - Cittadinanza (%) | `DCCV_NEET1` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_1` | Classi di età quinquennali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_10` | Serie ricostruite dal IV 1992 - dati regionali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_11` | Classi di età quinquennali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_12` | Tutte le età | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_13` | Cittadinanza | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_14` | Ruolo in famiglia | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_15` | Cittadinanza, ruolo in famiglia | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_16` | Status di studente | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_17` | Dati regionali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_18` | Serie ricostruite dal I 1977 - età | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_19` | Serie ricostruite dal IV 1992 - dettaglio età | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_2` | Tutte le età | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_20` | Serie ricostruite dal IV 1992 - dati regionali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_3` | Cittadinanza | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_4` | Ruolo in famiglia | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_5` | Cittadinanza, ruolo in famiglia | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_6` | Status di studente | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_7` | Dati regionali | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_8` | Serie ricostruite dal I 1977 - età | `DCCV_POPCOND1_UNT2020` |
| `532_1195_DF_DCCV_POPCOND1_UNT2020_9` | Serie ricostruite dal IV 1992 - dettaglio età | `DCCV_POPCOND1_UNT2020` |
| `532_930_DF_DCCV_POPCOND1_1` | Classe di età | `DCCV_POPCOND1` |
| `532_930_DF_DCCV_POPCOND1_2` | Cittadinanza | `DCCV_POPCOND1` |
| `532_930_DF_DCCV_POPCOND1_3` | Status di studente | `DCCV_POPCOND1` |
| `532_930_DF_DCCV_POPCOND1_4` | Dati regionali | `DCCV_POPCOND1` |
| `532_930_DF_DCCV_POPCOND1_5` | Serie ricostruite dal I 2004 - età | `DCCV_POPCOND1` |
| `723_1036_DF_DCCV_FAMCOND1_1` | Presenza di occupati, pensionati, disoccupati | `DCCV_FAMCOND1` |
| `723_1036_DF_DCCV_FAMCOND1_2` | Presenza di occupati e stranieri | `DCCV_FAMCOND1` |
| `723_1036_DF_DCCV_FAMCOND1_3` | Tipologia di occupazione | `DCCV_FAMCOND1` |
| `723_1036_DF_DCCV_FAMCOND1_4` | Dati regionali | `DCCV_FAMCOND1` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_1` | Occupati, disoccupati, inattivi per età | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_2` | Occupati, disoccupati, inattivi per titolo di studio | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_3` | Occupati, disoccupati, inattivi per cittadinanza | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_4` | Genitori occupati, disoccupati, inattivi per numero di figli | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_5` | Genitori occupati, disoccupati, inattivi per età del figlio più piccolo | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_6` | Tassi per età | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_7` | Tassi dei genitori per numero dei figli | `DCCV_RUOLOFAMCOND` |
| `723_1040_DF_DCCV_RUOLOFAMCOND_8` | Tassi dei genitori per età del figlio più piccolo | `DCCV_RUOLOFAMCOND` |
| `723_1041_DF_DCCV_COPPIECOND_1` | Presenza di occupati, regime orario, età della donna e numero di figli | `DCCV_COPPIECOND` |
| `723_1041_DF_DCCV_COPPIECOND_2` | Presenza di occupati, regime orario, età della donna ed età del figlio più piccolo | `DCCV_COPPIECOND` |
| `723_1041_DF_DCCV_COPPIECOND_3` | Presenza di occupati, regime orario, età e titolo di studio della donna | `DCCV_COPPIECOND` |
| `723_1041_DF_DCCV_COPPIECOND_4` | Condizione occupazionale dei partner, presenza di figli e titolo di studio della donna | `DCCV_COPPIECOND` |
| `723_1041_DF_DCCV_COPPIECOND_5` | Dati regionali | `DCCV_COPPIECOND` |
| `723_1206_DF_DCCV_FAMCOND1_UNT2020_1` | Presenza di occupati, pensionati, disoccupati | `DCCV_FAMCOND1_UNT2020` |
| `723_1206_DF_DCCV_FAMCOND1_UNT2020_2` | Presenza di occupati e stranieri | `DCCV_FAMCOND1_UNT2020` |
| `723_1206_DF_DCCV_FAMCOND1_UNT2020_3` | Tipologia di occupazione | `DCCV_FAMCOND1_UNT2020` |
| `723_1206_DF_DCCV_FAMCOND1_UNT2020_4` | Dati regionali | `DCCV_FAMCOND1_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_1` | Presenza di occupati, regime orario, età della donna e numero di figli | `DCCV_COPPIECOND_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_2` | Presenza di occupati, regime orario, età della donna ed età del figlio più piccolo | `DCCV_COPPIECOND_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_3` | Presenza di occupati, regime orario, età e titolo di studio della donna | `DCCV_COPPIECOND_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_4` | Condizione occupazionale dei partner ed età della donna | `DCCV_COPPIECOND_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_5` | Condizione occupazionale dei partner, presenza di figli e titolo di studio della donna | `DCCV_COPPIECOND_UNT2020` |
| `723_1207_DF_DCCV_COPPIECOND_UNT2020_6` | Dati regionali | `DCCV_COPPIECOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_1` | Occupati, disoccupati, inattivi per età | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_2` | Occupati, disoccupati, inattivi per titolo di studio | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_3` | Occupati, disoccupati, inattivi per cittadinanza | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_4` | Genitori occupati, disoccupati, inattivi per numero di figli | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_5` | Genitori occupati, disoccupati, inattivi per età del figlio più piccolo | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_6` | Tassi per età | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_7` | Tassi dei genitori per numero dei figli | `DCCV_RUOLOFAMCOND_UNT2020` |
| `723_1208_DF_DCCV_RUOLOFAMCOND_UNT2020_8` | Tassi dei genitori per età del figlio più piccolo | `DCCV_RUOLOFAMCOND_UNT2020` |
| `DF_BULK_POPOLAZION` | Popolazione per condizione professionale e sesso – Tabella di sintesi - Dati trimestrali | `VIRTUALDSD` |
| `DF_BULK_STIMEPERGR` | Stime per grandi comuni e errori campionari- aggiornamento media annua | `VIRTUALDSD` |

### Censimento permanente delle Imprese (`Z1300ENT_CENS`): 364 dataflow

#### Proprietà, controllo, gestione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1102_DF_DCSI_CPI_CONTROLLO_1` | Proprietà, controllo, gestione - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_10` | Conseguenze del passaggio generazionale - Sezione Ateco, classe di addetti - reg. (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_11` | Conseguenze del passaggio generazionale - Divisione Ateco (2 digit), classe di addetti (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_12` | Conseguenze del passaggio generazionale - Classe di Ateco (4 digit) (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_13` | Tipo di gestione - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_14` | Tipo di gestione - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_15` | Tipo di gestione - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_16` | Tipo di gestione - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_17` | Ostacoli al passaggio generazionale - Macrosettori economici - prov. | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_18` | Ostacoli al passaggio generazionale - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_19` | Ostacoli al passaggio generazionale - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_2` | Proprietà, controllo, gestione - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_20` | Ostacoli al passaggio generazionale - Classe di Ateco (4 digit) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_21` | Obiettivi strategici perseguiti - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_22` | Obiettivi strategici perseguiti - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_23` | Obiettivi strategici perseguiti - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_24` | Obiettivi strategici perseguiti - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_25` | Obiettivi strategici futuri - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_26` | Obiettivi strategici futuri - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_27` | Obiettivi strategici futuri - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_28` | Obiettivi strategici futuri - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_3` | Proprietà, controllo, gestione - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_4` | Proprietà, controllo, gestione - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_5` | Periodo del passaggio generazionale - Macrosettori economici - prov. (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_6` | Periodo del passaggio generazionale - Sezione Ateco, classe di addetti - reg. (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_7` | Periodo del passaggio generazionale - Divisione Ateco (2 digit), classe di addetti (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_8` | Periodo del passaggio generazionale - Classe di Ateco (4 digit) (2018 - 2022) | `DCSI_CPI_CONTROLLO` |
| `742_1102_DF_DCSI_CPI_CONTROLLO_9` | Conseguenze del passaggio generazionale - Macrosettori economici - prov. (2018 - 2022) | `DCSI_CPI_CONTROLLO` |

#### Acquisizione di risorse umane

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1103_DF_DCSI_CPI_RISORSE_1` | Acquisizione di risorse umane - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_10` | Competenze - Sezione Ateco, classe di addetti - reg. (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_11` | Competenze - Divisione Ateco (2 digit), classe di addetti (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_12` | Competenze - Classe di Ateco (4 digit) (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_13` | Ostacoli - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_14` | Ostacoli - Sezione Ateco, classe di addetti - reg. (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_15` | Ostacoli - Divisione Ateco (2 digit), classe di addetti (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_16` | Ostacoli - Classe di Ateco (4 digit) (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_17` | Modalità di acquisizione - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_18` | Modalità di acquisizione - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_19` | Modalità di acquisizione - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_2` | Acquisizione di risorse umane - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_20` | Modalità di acquisizione - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_21` | Area funzionale interessata - Macrosettori economici - prov. | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_22` | Area funzionale interessata - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_23` | Area funzionale interessata - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_24` | Area funzionale interessata - Classe di Ateco (4 digit) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_25` | Pratiche di gestione del personale - Macrosettori economici - prov. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_26` | Pratiche di gestione del personale - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_27` | Pratiche di gestione del personale - Divisione Ateco (2 digit), classe di addetti (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_28` | Pratiche di gestione del personale - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_29` | Pratiche per attrarre e/o trattenere personale qualificato - Macrosettori economici - prov. (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_3` | Acquisizione di risorse umane - Sezione Ateco, classe di addetti - reg. (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_30` | Pratiche per attrarre e/o trattenere personale qualificato - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_31` | Pratiche per attrarre e/o trattenere personale qualificato - Divisione Ateco (2 digit), classe di addetti (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_32` | Pratiche per attrarre e/o trattenere personale qualificato - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_4` | Acquisizione di risorse umane - Classe di Ateco (4 digit) (2018 - 2022 - 2025) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_5` | Posizione professionale - Macrosettori economici - prov. (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_6` | Posizione professionale - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_7` | Posizione professionale - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_8` | Posizione professionale - Classe di Ateco (4 digit) (2018 - 2022) | `DCSI_CPI_RISORSE` |
| `742_1103_DF_DCSI_CPI_RISORSE_9` | Competenze - Macrosettori economici - prov. (2018 - 2022) | `DCSI_CPI_RISORSE` |

#### Formazione non obbligatoria

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1105_DF_DCSI_CPI_FORMAZIONE_1` | Formazione non obbligatoria - Macrosettori economici - prov. (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_10` | Competenze - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_11` | Competenze - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_12` | Competenze - Classe di Ateco (4 digit) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_13` | Personale coinvolto - Macrosettori economici - prov. (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_14` | Personale coinvolto - Sezione Ateco, classe di addetti - reg. (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_15` | Personale coinvolto - Divisione Ateco (2 digit), classe di addetti (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_16` | Personale coinvolto - Classe di Ateco (4 digit) (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_17` | Andamento della spesa per formazione - Macrosettori economici - prov. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_18` | Andamento della spesa per formazione - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_19` | Andamento della spesa per formazione - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_2` | Formazione non obbligatoria - Sezione Ateco, classe di addetti - reg. (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_20` | Andamento della spesa per formazione - Classe di Ateco (4 digit) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_21` | Limitazione nella spesa o mancata formazione - Macrosettori economici - prov. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_22` | Limitazione nella spesa o mancata formazione - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_23` | Limitazione nella spesa o mancata formazione - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_24` | Limitazione nella spesa o mancata formazione - Classe di Ateco (4 digit) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_3` | Formazione non obbligatoria - Classe di Ateco (4 digit) (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_4` | Formazione non obbligatoria - Divisione Ateco (2 digit), classe di addetti (2018 - 2025) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_5` | Attività di formazione - Macrosettori economici - prov. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_6` | Attività di formazione - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_7` | Attività di formazione - Classe di Ateco (4 digit) | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_8` | Attività di formazione - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FORMAZIONE` |
| `742_1105_DF_DCSI_CPI_FORMAZIONE_9` | Competenze - Macrosettori economici - prov. | `DCSI_CPI_FORMAZIONE` |

#### Relazioni tra imprese

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1106_DF_DCSI_CPI_RELAZIONI_1` | Relazioni tra imprese - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_10` | Numero delle controparti - Sezione Ateco, classe di addetti - reg. (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_11` | Relazioni tra imprese - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_12` | Tipo di controparti - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_13` | Motivi della relazione - Divisione Ateco (2 digit), classe di addetti (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_14` | Numero delle controparti - Divisione Ateco (2 digit), classe di addetti (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_15` | Difficoltà nell'attivare relazioni - Divisione Ateco (2 digit), classe di addetti (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_16` | Relazioni tra imprese - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_17` | Tipo di controparti - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_18` | Motivi della relazione - Classe di Ateco (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_19` | Numero delle controparti - Classe di Ateco (4 digit) (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_2` | Tipo di controparti - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_20` | Difficoltà nell'attivare relazioni - Classe di Ateco (4 digit) (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_21` | Aree funzionali interessate - Macrosettori economici - prov. (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_22` | Aree funzionali interessate - Divisione Ateco (2 digit), classe di addetti (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_23` | Aree funzionali interessate - Sezione Ateco, classe di addetti - reg.(2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_24` | Aree funzionali interessate - Classe di Ateco (4 digit) (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_25` | Subfornitore principale - Macrosettori economici - prov. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_26` | Subfornitore principale - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_27` | Subfornitore principale - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_28` | Subfornitore principale - Classe di Ateco (4 digit) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_29` | Main customer - Economic sectors - prov. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_3` | Motivi della relazione - Macrosettori economici - prov. (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_30` | Committente principale - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_31` | Committente principale - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_32` | Committente principale - Classe di Ateco (4 digit) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_33` | Attività imprese partner - Macrosettori economici - prov. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_34` | Attività imprese partner - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_35` | Attività imprese partner - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_36` | Attività imprese partner - Classe di Ateco (4 digit) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_4` | Numero delle controparti - Macrosettori economici - prov. (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_5` | Difficoltà nell'attivare relazioni - Macrosettori economici - prov. (2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_6` | Relazioni tra imprese - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_7` | Tipo di controparti - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_8` | Difficoltà nell'attivare relazioni - Sezione Ateco, classe di addetti - reg.(2018 2022) | `DCSI_CPI_RELAZIONI` |
| `742_1106_DF_DCSI_CPI_RELAZIONI_9` | Motivi della relazione - Sezione Ateco, classe di addetti - reg. (2018 2022) | `DCSI_CPI_RELAZIONI` |

#### Competitività e mercato

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1107_DF_DCSI_CPI_MERCATO_10` | Ostacoli alla capacità competitiva - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_11` | Ostacoli alla capacità competitiva - Classe di Ateco (4 digit) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_12` | Punti di forza della capacità competitiva - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_13` | Mercato geografico di riferimento - Classe di Ateco (4 digit) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_14` | Ostacoli alla capacità competitiva - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_15` | Punti di forza della capacità competitiva - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_16` | Mercato geografico di riferimento - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_17` | Competitività e mercato - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_18` | Mercato geografico di riferimento - Macrosettori economici - prov. | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_19` | Punti di forza della capacità competitiva - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_20` | Ostacoli alla capacità competitiva - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_21` | Cliente - Macrosettori economici - prov.(2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_22` | Cliente - Sezione Ateco, classe di addetti - reg.(2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_23` | Cliente - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_24` | Cliente - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_25` | Criterio di determinazione dei prezzi - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_26` | Prices determination criterion - Nace sectors, class of persons employed - reg. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_27` | Criterio di determinazione dei prezzi - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_28` | Criterio di determinazione dei prezzi - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_29` | Capacità competitiva - Macrosettori economici - prov. | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_30` | Capacità competitiva - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_31` | Capacità competitiva - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_32` | Capacità competitiva - Classe di Ateco (4 digit) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_5` | Competitività e mercato - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_6` | Competitività e mercato - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_7` | Competitività e mercato - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_8` | Mercato geografico di riferimento - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_MERCATO` |
| `742_1107_DF_DCSI_CPI_MERCATO_9` | Punti di forza della capacità competitiva - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_MERCATO` |

#### Fonti di finanziamento

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1111_DF_DCSI_CPI_FINANZA_10` | Utilizzo delle fonti - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_11` | Utilizzo delle fonti - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_12` | Fonti di finanziamento - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_13` | Dipendenza da fonti esterne - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_14` | Dipendenza da fonti esterne - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_15` | Dipendenza da fonti esterne - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_16` | Dipendenza da fonti esterne - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_17` | Dipendenza dalle banche - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_18` | Dipendenza dalle banche - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_19` | Dipendenza dalle banche - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_20` | Dipendenza dalle banche - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_21` | Numero di banche - NUM - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_22` | Numero di banche - NUM - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_23` | Numero di banche - NUM - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_24` | Numero di banche - NUM - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_25` | Quota di indebitamento - QUO - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_26` | Tipologia della banca principale - TIP - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_27` | Determinanti nella scelta della banca - DET - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_28` | Richieste di valutazione della banca - RIC - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_29` | Strumenti per migliorare la posizione creditizia - STR - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_30` | Quota di indebitamento - QUO - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_31` | Tipologia della banca principale - TIP - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_32` | Determinanti nella scelta della banca - DET - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_33` | Richieste di valutazione della banca - RIC - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_34` | Strumenti per migliorare la posizione creditizia - STR - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_35` | Quota di indebitamento - QUO - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_36` | Tipologia della banca principale - TIP - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_37` | Determinanti nella scelta della banca - DET - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_38` | Richieste di valutazione della banca - RIC - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_39` | Strumenti per migliorare la posizione creditizia - STR - Classe di Ateco (4 digit) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_40` | Quota di indebitamento - QUO - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_41` | Tipologia della banca principale - TIP - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_42` | Determinanti nella scelta della banca - DET - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_43` | Richieste di valutazione della banca - RIC - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_44` | Strumenti per migliorare la posizione creditizia - STR - Sezione Ateco, classe di addetti - reg. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_5` | Fonti di finanziamento - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_6` | Utilizzo delle fonti - Macrosettori economici - prov. | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_7` | Fonti di finanziamento - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_8` | Utilizzo delle fonti - Divisione Ateco (2 digit), classe di addetti | `DCSI_CPI_FINANZA` |
| `742_1111_DF_DCSI_CPI_FINANZA_9` | Fonti di finanziamento - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_FINANZA` |

#### Internazionalizzazione produttiva

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1115_DF_DCSI_CPI_INTERNAZ_1` | Internazionalizzazione produttiva - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_10` | Aree di delocalizzazione - Contratti/Accordi - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_11` | Destinazione della produzione - Contratti/Accordi - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_12` | Aree di delocalizzazione - IDE - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_13` | Destinazione della produzione - IDE - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_14` | Aree di delocalizzazione - Contratti/Accordi - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_15` | Destinazione della produzione - Contratti/Accordi - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_16` | Aree di delocalizzazione - IDE - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_17` | Destinazione della produzione - IDE - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_18` | Aree di delocalizzazione - Contratti/Accordi - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_19` | Destinazione della produzione - Contratti/Accordi - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_2` | Internazionalizzazione produttiva - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_20` | Destinazione della produzione - Contratti/Accordi - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_21` | Tipo di impresa cui è stato fornito un servizio - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_22` | Tipo di impresa cui è stato fornito un servizio - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_23` | Tipo di impresa cui è stato fornito un servizio - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_24` | Tipo di impresa cui è stato fornito un servizio - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_25` | Tipo di impresa cui è stato commissionato un servizio - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_26` | Tipo di impresa cui è stato commissionato un servizio - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_27` | Tipo di impresa cui è stato commissionato un servizio - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_28` | Tipo di impresa cui è stato commissionato un servizio - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_29` | Aree di delocalizzazione dell'attività produttiva - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_3` | Internazionalizzazione produttiva - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_30` | Aree di delocalizzazione dell'attività produttiva - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_31` | Aree di delocalizzazione dell'attività produttiva - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_32` | Aree di delocalizzazione dell'attività produttiva - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_33` | Ostacoli alla delocalizzazione - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_34` | Ostacoli alla delocalizzazione - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_35` | Ostacoli alla delocalizzazione - Divisione Ateco (2 digit), classe di addetti (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_36` | Ostacoli alla delocalizzazione - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_4` | Internazionalizzazione produttiva - Classe di Ateco (4 digit) (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_5` | Aree di delocalizzazione - IDE - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_6` | Destinazione della produzione - IDE - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_7` | Aree di delocalizzazione - Contratti/Accordi - Macrosettori economici - prov. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_8` | Aree di delocalizzazione - IDE - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |
| `742_1115_DF_DCSI_CPI_INTERNAZ_9` | Destinazione della produzione - IDE - Sezione Ateco, classe di addetti - reg. (2018-2022) | `DCSI_CPI_INTERNAZ` |

#### Azioni per sostenibilità ambientale, responsabilità sociale e sicurezza

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1136_DF_DCSI_CPI_ENVRESSINT_1` | Azioni per sostenibilità ambientale, responsabilità sociale e sicurezza - Macrosettori economici - prov | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_10` | Strumenti finanziari - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_11` | Strumenti finanziari - Classe di Ateco (4 digit) | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_12` | Strumenti finanziari - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_13` | Modalità di finanziamento - Macrosettori economici - prov | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_14` | Modalità di finanziamento - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_15` | Modalità di finanziamento - Classe di Ateco (4 digit) | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_16` | Modalità di finanziamento - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_2` | Azioni per sostenibilità ambientale, responsabilità sociale e sicurezza - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_3` | Azioni per sostenibilità ambientale, responsabilità sociale e sicurezza - Classe di Ateco (4 digit) | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_4` | Azioni per sostenibilità ambientale, responsabilità sociale e sicurezza - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_5` | Motivazioni - Macrosettori economici - prov | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_6` | Motivazioni - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_7` | Motivazioni - Classe di Ateco (4 digit) | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_8` | Motivazioni - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVRESSINT` |
| `742_1136_DF_DCSI_CPI_ENVRESSINT_9` | Strumenti finanziari - Macrosettori economici - prov | `DCSI_CPI_ENVRESSINT` |

#### Strategie per la sostenibilità ambientale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1137_DF_DCSI_CPI_ENVIROM_1` | Strategie per la sostenibilità ambientale - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_10` | Azioni per ridurre i consumi - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_11` | Azioni per ridurre i consumi - Classe di Ateco (4 digit) | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_12` | Azioni per ridurre i consumi - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_13` | Strategie di promozione - Macrosettori economici - prov | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_14` | Strategie di promozione - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_15` | Strategie di promozione - Classe di Ateco (4 digit) | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_16` | Strategie di promozione - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_2` | Strategie per la sostenibilità ambientale - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_3` | Strategie per la sostenibilità ambientale - Classe di Ateco (4 digit) | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_4` | Strategie per la sostenibilità ambientale - Macro settori economici - prov | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_5` | Tipologie di investimento - Macrosettori economici - prov | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_6` | Tipologie di investimento - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_7` | Tipologie di investimento - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_8` | Tipologie di investimento - Classe di Ateco (4 digit) | `DCSI_CPI_ENVIROM` |
| `742_1137_DF_DCSI_CPI_ENVIROM_9` | Azioni per ridurre i consumi - Macrosettori economici - prov | `DCSI_CPI_ENVIROM` |

#### Strategie per il benessere lavorativo e di interesse collettivo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1138_DF_DCSI_CPI_LABCOLL_1` | Strategie per il benessere lavorativo e di interesse collettivo - Macrosettori economici - prov. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_10` | Azioni intraprese a sostegno della genitorialità - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_11` | Azioni intraprese a sostegno della genitorialità - Classe di Ateco (4 digit) | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_12` | Azioni intraprese a sostegno della genitorialità - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_13` | Azioni da intraprendere a sostegno della genitorialità - Macrosettori economici - prov. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_14` | Azioni da intraprendere a sostegno della genitorialità - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_15` | Azioni da intraprendere a sostegno della genitorialità - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_16` | Azioni da intraprendere a sostegno della genitorialità - Classe di Ateco (4 digit) | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_17` | Iniziative di interesse collettivo - Macrosettori economici - prov. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_18` | Iniziative di interesse collettivo - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_19` | Iniziative di interesse collettivo - Classe di Ateco (4 digit) | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_2` | Strategie per il benessere lavorativo e di interesse collettivo - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_20` | Iniziative di interesse collettivo - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_3` | Strategie per il benessere lavorativo e di interesse collettivo - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_4` | Strategie per il benessere lavorativo e di interesse collettivo - Classe di Ateco (4 digit) | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_5` | Benessere lavorativo - Macrosettori economici - prov. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_6` | Benessere lavorativo - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_7` | Benessere lavorativo - Classe di Ateco (4 digit) | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_8` | Benessere lavorativo - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LABCOLL` |
| `742_1138_DF_DCSI_CPI_LABCOLL_9` | Azioni intraprese a sostegno della genitorialità - Macrosettori economici - prov. | `DCSI_CPI_LABCOLL` |

#### Strategie a beneficio del territorio e per la sicurezza

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1139_DF_DCSI_CPI_LOCSEC_1` | Strategie a beneficio del territorio e per la sicurezza - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_10` | Fattori di successo delle iniziative - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_11` | Fattori di successo delle iniziative - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_12` | Fattori di successo delle iniziative - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_13` | Aspetti connessi alla sicurezza - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_14` | Aspetti connessi alla sicurezza - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_15` | Aspetti connessi alla sicurezza - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_16` | Aspetti connessi alla sicurezza - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_17` | Motivi di rilevanza della sicurezza - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_18` | Motivi di rilevanza della sicurezza - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_19` | Motivi di rilevanza della sicurezza - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_2` | Strategie a beneficio del territorio e per la sicurezza - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_20` | Motivi di rilevanza della sicurezza - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_21` | Azioni per garantire la sicurezza - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_22` | Azioni per garantire la sicurezza - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_23` | Azioni per garantire la sicurezza - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_24` | Azioni per garantire la sicurezza - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_3` | Strategie a beneficio del territorio e per la sicurezza - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_4` | Strategie a beneficio del territorio e per la sicurezza - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_5` | Iniziative per rafforzare le conoscenze - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_6` | Iniziative per rafforzare le conoscenze - Sezioni Ateco, classe di addetti - reg. | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_7` | Iniziative per rafforzare le conoscenze - Divisione di Ateco (2 digit), classe di addetti | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_8` | Iniziative per rafforzare le conoscenze - Classe di Ateco (4 digit) | `DCSI_CPI_LOCSEC` |
| `742_1139_DF_DCSI_CPI_LOCSEC_9` | Fattori di successo delle iniziative - Macrosettori economici - prov. | `DCSI_CPI_LOCSEC` |

#### Innovazione e piattaforme digitali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1142_DF_CPI_INNOVDIG_1` | Innovazione e piattaforme digitali - Macrosettori economici - prov (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_10` | Piattaforme digitali - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_11` | Piattaforme digitali - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_12` | Piattaforme digitali - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_13` | Conseguenze dell'utilizzo di piattaforme digitali - Macrosettori economici - prov | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_14` | Conseguenze dell'utilizzo di piattaforme digitali - Sezioni Ateco, classe di addetti - reg. | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_15` | Conseguenze dell'utilizzo di piattaforme digitali - Divisione di Ateco (2 digit), classe di addetti | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_16` | Conseguenze dell'utilizzo di piattaforme digitali - Classe di Ateco (4 digit) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_2` | Innovazione e piattaforme digitali - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_3` | Innovazione e piattaforme digitali - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_4` | Innovazione e piattaforme digitali - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_5` | Progetti di innovazione - Macrosettori economici - prov. (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_6` | Progetti di innovazione - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_7` | Progetti di innovazione - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_8` | Progetti di innovazione - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_INNOVDIG` |
| `742_1142_DF_CPI_INNOVDIG_9` | Piattaforme digitali - Macrosettori economici - prov (2018 - 2022) | `CPI_INNOVDIG` |

#### Software gestionali, cloud, investimenti digitali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1145_DF_CPI_CLOUDINV_1` | Software gestionali, cloud, investimenti digitali - Macrosettori economici - prov. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_10` | Servizi cloud - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_11` | Servizi cloud - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_12` | Servizi cloud - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_13` | Investimenti effettuati - Macrosettori economici - prov. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_14` | Investimenti effettuati - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_15` | Investimenti effettuati - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_16` | Investimenti effettuati - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_17` | Investimenti previsti - Macrosettori economici - prov (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_18` | Investimenti previsti - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_19` | Investimenti previsti - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_2` | Software gestionali, cloud, investimenti digitali - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_20` | Investimenti previsti - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_21` | Conseguenze dei processi di digitalizzazione - Macrosettori economici - prov | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_22` | Conseguenze dei processi di digitalizzazione - Sezioni Ateco, classe di addetti - reg. | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_23` | Conseguenze dei processi di digitalizzazione - Divisione di Ateco (2 digit), classe di addetti | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_24` | Conseguenze dei processi di digitalizzazione - Classe di Ateco (4 digit) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_3` | Software gestionali, cloud, investimenti digitali - Divisione di Ateco (2 digit), classe di addetti (2018-2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_4` | Software gestionali, cloud, investimenti digitali - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_5` | Software per la gestione aziendale - Macrosettori economici - prov. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_6` | Software per la gestione aziendale - Sezioni Ateco, classe di addetti - reg. (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_7` | Software per la gestione aziendale - Divisione di Ateco (2 digit), classe di addetti (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_8` | Software per la gestione aziendale - Classe di Ateco (4 digit) (2018 - 2022) | `CPI_CLOUDINV` |
| `742_1145_DF_CPI_CLOUDINV_9` | Servizi cloud - Macrosettori economici - prov. (2018 - 2022) | `CPI_CLOUDINV` |

#### Formazione e competenze digitali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `742_1146_DF_CPI_TRAINDIG_1` | Formazione e competenze digitali - Macrosettori economici - prov | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_10` | Competenze digitali possedute - COMPP - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_11` | Competenze digitali possedute - COMPP - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_12` | Competenze digitali possedute - COMPP - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_13` | Competenze digitali rilevanti - COMPR - Macrosettori economici - prov | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_14` | Competenze digitali rilevanti - COMPR - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_15` | Competenze digitali rilevanti - COMPR - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_16` | Competenze digitali rilevanti - COMPR - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_17` | Mansioni professionali rilevanti - MANS - Macrosettori economici - prov | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_18` | Mansioni professionali rilevanti - MANS - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_19` | Mansioni professionali rilevanti - MANS - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_2` | Formazione e competenze digitali - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_20` | Mansioni professionali rilevanti - MANS - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_21` | Azioni per affrontare le conseguenze - AZI - Macrosettori economici - prov | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_22` | Azioni per affrontare le conseguenze - AZI - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_23` | Azioni per affrontare le conseguenze - AZI - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_24` | Azioni per affrontare le conseguenze - AZI - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_3` | Formazione e competenze digitali - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_4` | Formazione e competenze digitali - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_5` | Attività di formazione - FORM - Macrosettori economici - prov | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_6` | Attività di formazione - FORM - Sezioni Ateco, classe di addetti - reg. | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_7` | Attività di formazione - FORM - Divisione di Ateco (2 digit), classe di addetti | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_8` | Attività di formazione - FORM - Classe di Ateco (4 digit) | `CPI_TRAINDIG` |
| `742_1146_DF_CPI_TRAINDIG_9` | Competenze digitali possedute - COMPP - Macrosettori economici - prov | `CPI_TRAINDIG` |

### Imprese (`Z0900ENT`): 355 dataflow

#### Competitività

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `161_267_DF_DCSP_SBSNAZ_1` | Risultati economici delle imprese - Principali dati | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_10` | Fatturato | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_11` | Costo del lavoro | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_12` | Margine operativo lordo | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_13` | Competitività di costo | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_14` | Numero di addetti e dipendenti | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_2` | Tutti i settori economici (Ateco 4 cifre) | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_3` | Tutti i settori economici (Ateco 4 cifre) e classe di addetti | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_4` | Industria (Ateco 3 cifre) e classe di addetti | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_5` | Commercio e servizi (Ateco 3 cifre) e classe di addetti | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_6` | Commercio (Ateco 2 cifre) e classe di fatturato | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_7` | Investimenti per la tutela dell'ambiente | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_8` | Principali indicatori di performance | `DCSP_SBSNAZ` |
| `161_267_DF_DCSP_SBSNAZ_9` | Valore aggiunto | `DCSP_SBSNAZ` |
| `161_268_DF_DCSP_SBSREG_1` | Risultati economici delle imprese - reg. | `DCSP_SBSREG` |

#### Struttura

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_1` | Unità locali e addetti - Territorio anno riferimento dati - Principali dati | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_2` | Settori economici (Ateco 5 cifre) - tipo e ampiezza demografica dei comuni e prov. | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_3` | Settori economici (Ateco 3 cifre) - com. | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_4` | Classe di addetti, settori economici (Ateco 5 cifre) - Italia | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_5` | Classe di addetti, settori economici (Ateco 4 cifre) - rip. | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_6` | Classe di addetti, settori economici (Ateco 3 cifre) - prov. | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_7` | Classe di addetti, settori economici (Ateco 2 cifre) - com. | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_8` | Classe di addetti, settori economici (Ateco 1 cifra) - sll 2011 | `DICA_ASIAULP_TERRIFDATA` |
| `183_1163_DF_DICA_ASIAULP_TERRIFDATA_9` | Classe di addetti, settori economici (Ateco 1 cifra) - sll 2021 | `DICA_ASIAULP_TERRIFDATA` |
| `183_203_DF_DICA_ACDP_1` | Imprese - occupati - Principali dati | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_10` | Settori economici (Ateco 3 cifre), età | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_11` | Settori economici (Ateco 3 cifre), paese di nascita | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_12` | Sesso, classe di addetti | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_13` | Sesso, forma giuridica | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_14` | Sesso, età impresa | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_15` | Età, classe di addetti | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_16` | Età, forma giuridica | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_17` | Età, età impresa | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_18` | Paese nascita, classe di addetti | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_19` | Paese nascita, forma giuridica | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_2` | Macrosettori economici, classe di addetti | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_20` | Paese nascita, età impresa | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_3` | Macrosettori economici, forma giuridica | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_4` | Macrosettori economici, età impresa | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_5` | Settori economici (Ateco 2 cifre) | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_6` | Classe di addetti - rip. | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_7` | Forma giuridica - rip. | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_8` | Età impresa - rip. | `DICA_ACDP` |
| `183_203_DF_DICA_ACDP_9` | Settori economici (Ateco 3 cifre), sesso | `DICA_ACDP` |
| `183_207_DF_DICA_AESTCP_1` | Imprese - lavoratori esterni per compensi percepiti e periodo di attività - Principali dati | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_10` | Età impresa - rip. | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_11` | Impresa con dipendenti - rip. | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_12` | Regioni | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_13` | Classe di addetti | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_14` | Forma giuridica | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_15` | Età impresa | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_16` | Impresa con dipendenti | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_2` | Settori economici (Ateco 3 cifre) - reg. | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_3` | Macrosettori economici, classe di addetti | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_4` | Macrosettori economici, forma giuridica | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_5` | Macrosettori economici, età impresa | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_6` | Macrosettori economici, impresa con dipendenti | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_7` | Settori economici (Ateco 2 cifre) | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_8` | Classe di addetti - rip. | `DICA_AESTCP` |
| `183_207_DF_DICA_AESTCP_9` | Forma giuridica - rip. | `DICA_AESTCP` |
| `183_208_DF_DICA_AESTLP_1` | Imprese - lavoratori esterni - Principali dati | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_10` | Regioni | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_11` | Classe di addetti | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_12` | Forma giuridica | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_13` | Età impresa e impresa con dipendenti | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_2` | Settori economici (Ateco 3 cifre) - reg. | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_3` | Macrosettori economici, classe di addetti | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_4` | Macrosettori economici, forma giuridica | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_5` | Macrosettori economici, età impresa e impresa con dipendenti | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_6` | Settori economici (Ateco 2 cifre) | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_7` | Classe di addetti - rip. | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_8` | Forma giuridica - rip. | `DICA_AESTLP` |
| `183_208_DF_DICA_AESTLP_9` | Età impresa e impresa con dipendenti - rip. | `DICA_AESTLP` |
| `183_275_DF_DICA_AINDP_1` | Imprese - lavoratori indipendenti - Principali dati | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_10` | Sesso | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_11` | Età | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_12` | Paese di nascita | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_13` | Classe di addetti | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_14` | Forma giuridica | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_15` | Età impresa | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_16` | Impresa con dipendenti, sesso | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_17` | Impresa con dipendenti, età | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_18` | Impresa con dipendenti, paese di nascita | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_19` | Impresa con dipendenti, tipo di lavoratore indipendente | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_2` | Settori economici (Ateco 3 cifre) | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_3` | Macrosettori economici, classe di addetti | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_4` | Macrosettori economici, forma giuridica | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_5` | Macrosettori economici, età impresa, impresa con dipendenti | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_6` | Settori economici (Ateco 2 cifre) | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_7` | Classe di addetti - rip. | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_8` | Forma giuridica - rip. | `DICA_AINDP` |
| `183_275_DF_DICA_AINDP_9` | Età della impresa, impresa con dipendenti - rip. | `DICA_AINDP` |
| `183_276_DF_DICA_AINTP_1` | Imprese - lavoratori temporanei - Principali dati | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_10` | Regioni | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_11` | Classe di addetti | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_12` | Forma giuridica | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_13` | Età impresa | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_14` | Impresa con dipendenti, sesso | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_15` | Impresa con dipendenti, età | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_16` | Impresa con dipendenti, paese di nascita | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_17` | Impresa con dipendenti, periodo di attività svolto nell'impresa utilizzatrice | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_2` | Settori economici (Ateco 3 cifre) - reg. | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_3` | Macrosettori economici, classe di addetti | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_4` | Macrosettori economici, forma giuridica | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_5` | Macrosettori economici, età impresa, impresa con dipendenti | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_6` | Settori economici (Ateco 2 cifre) | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_7` | Classe di addetti - rip. | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_8` | Forma giuridica - rip. | `DICA_AINTP` |
| `183_276_DF_DICA_AINTP_9` | Età impresa, impresa con dipendenti - rip. | `DICA_AINTP` |
| `183_277_DF_DICA_ASIAUE1P_1` | Imprese e addetti - Principali dati | `DICA_ASIAUE1P` |
| `183_277_DF_DICA_ASIAUE1P_2` | Imprese e addetti - Forma giuridica, settori economici (Ateco 5 cifre) - Italia | `DICA_ASIAUE1P` |
| `183_277_DF_DICA_ASIAUE1P_3` | Imprese e addetti - Forma giuridica, settori economici (Ateco 4 cifre) - ripartizioni | `DICA_ASIAUE1P` |
| `183_277_DF_DICA_ASIAUE1P_4` | Imprese e addetti - Forma giuridica, settori economici (Ateco 3 cifre) - province | `DICA_ASIAUE1P` |
| `183_277_DF_DICA_ASIAUE1P_5` | Imprese e addetti - Forma giuridica, settori economici (Ateco 2 cifre) , classe di addetti - province | `DICA_ASIAUE1P` |
| `183_285_DF_DICA_ASIAULP_1` | Unità locali e addetti - Principali dati | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_10` | Classe di addetti, settori economici (Ateco 1 cifra) - sll 2021 | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_2` | Settori economici (Ateco 5 cifre) - tipo e ampiezza demografica dei comuni e prov. | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_3` | Settori economici (Ateco 3 cifre) - com. | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_4` | Classe di addetti, settori economici (Ateco 5 cifre) - Italia | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_5` | Classe di addetti, settori economici (Ateco 4 cifre) - rip. | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_6` | Classe di addetti, settori economici (Ateco 3 cifre) - prov. | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_7` | Classe di addetti, settori economici (Ateco 2 cifre) - com. | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_8` | Classe di addetti, settori economici (Ateco 1 cifra) - sll 2011 | `DICA_ASIAULP` |
| `183_285_DF_DICA_ASIAULP_9` | Classe di addetti, settori economici (Ateco 1 cifra) - sll 2001 | `DICA_ASIAULP` |
| `183_286_DF_DICA_ADIPWP_1` | Imprese - lavoratori dipendenti - Principali dati | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_10` | Forma giuridica, età - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_11` | Forma giuridica, paese di nascita - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_12` | Settori economici (Ateco 3 cifre) - reg. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_13` | Settori economici (Ateco 1 cifra) - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_14` | Classe di addetti - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_15` | Forma giuridica - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_16` | Età impresa - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_17` | Macrosettori economici, classe di addetti | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_18` | Macrosettori economici, età impresa | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_19` | Macrosettori economici - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_2` | Macrosettori economici, classe di addetti | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_20` | Settori economici (Ateco 2 cifre) | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_21` | Classe di addetti - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_22` | Età impresa - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_23` | Regioni | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_24` | Forma giuridica, sesso - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_25` | Forma giuridica, età - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_26` | Forma giuridica, paese di nascita - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_27` | Settori economici (Ateco 3 cifre) - reg. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_28` | Settori economici (Ateco 1 cifra) - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_29` | Classe di addetti - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_3` | Macrosettori economici, età impresa | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_30` | Forma giuridica - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_31` | Età impresa - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_32` | Macrosettori economici, classe di addetti | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_33` | Macrosettori economici, età impresa | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_34` | Macrosettori economici - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_35` | Settori economici (Ateco 2 cifre) | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_36` | Classe di addetti - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_37` | Età impresa - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_38` | Regioni | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_39` | Forma giuridica, sesso - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_4` | Macrosettori economici - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_40` | Forma giuridica, età - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_41` | Forma giuridica, paese di nascita - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_42` | Settori economici (Ateco 3 cifre) - reg. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_43` | Settori economici (Ateco 1 cifra) - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_44` | Classe di addetti - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_45` | Forma giuridica - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_46` | Età impresa - prov. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_5` | Settori economici (Ateco 2 cifre) | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_6` | Classe di addetti - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_7` | Età impresa - rip. | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_8` | Regioni | `DICA_ADIPWP` |
| `183_286_DF_DICA_ADIPWP_9` | Forma giuridica, sesso - rip. | `DICA_ADIPWP` |
| `183_332_DF_DICA_ASIAULOCCP_1` | Classe di addetti, sesso, età - prov. | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_2` | Classe di addetti, paese di nascita - prov. | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_3` | Classe di addetti, qualifica professionale - prov | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_4` | Settori economici (Ateco 3 cifre), sesso - prov. | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_5` | Settori economici (Ateco 3 cifre), età - prov. | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_6` | Settori economici (Ateco 3 cifre), paese di nascita - prov. | `DICA_ASIAULOCCP` |
| `183_332_DF_DICA_ASIAULOCCP_7` | Settori economici (Ateco 3 cifre), qualifica professionale - prov. | `DICA_ASIAULOCCP` |
| `183_336_DF_DICA_ADIPPP_1` | Sesso, macrosettori economici | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_2` | Sesso, classe di addetti | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_3` | Sesso - reg. | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_4` | Età, macrosettori economici | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_5` | Età, classe di addetti | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_6` | Età - reg. | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_7` | Paese di nascita, macrosettori economici | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_8` | Paese di nascita, classe di addetti | `DICA_ADIPPP` |
| `183_336_DF_DICA_ADIPPP_9` | Paese di nascita - reg. | `DICA_ADIPPP` |
| `183_464_DF_DICA_TISTUDIO_1` | Imprese - occupati per titolo di studio - Principali dati | `DICA_TISTUDIO` |
| `183_464_DF_DICA_TISTUDIO_2` | Qualifica professionale - rip. | `DICA_TISTUDIO` |
| `183_464_DF_DICA_TISTUDIO_3` | Paese di nascita, sesso, età - rip. | `DICA_TISTUDIO` |
| `183_464_DF_DICA_TISTUDIO_4` | Sesso - reg. | `DICA_TISTUDIO` |
| `183_464_DF_DICA_TISTUDIO_5` | Età - reg. | `DICA_TISTUDIO` |
| `183_464_DF_DICA_TISTUDIO_6` | Paese di nascita - reg. | `DICA_TISTUDIO` |
| `83_277_DF_DICA_ASIAAGR_1` | Settori economici (Ateco 5 cifre) | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_2` | Settori economici (Ateco 4 cifre) - rip. | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_3` | Settori economici (Ateco 3 cifre) - prov. | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_4` | Classe di addetti, settori economici (Ateco 3 cifre) | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_5` | Classe di addetti - prov. | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_6` | Forma giuridica, settori economici (Ateco 3 cifre) | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_7` | Forma giuridica, classe di addetti - reg. | `DICA_ASIAAGR` |
| `83_277_DF_DICA_ASIAAGR_8` | Forma giuridica - prov | `DICA_ASIAAGR` |
| `8_277_DF_DICA_ASIAUE1P_ENT_1` | Imprese e addetti (Ent) - Principali dati | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_2` | Imprese e addetti (Ent) - Forma giuridica, settori economici (Ateco 5 cifre) - Italia | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_3` | Imprese e addetti (Ent) - Forma giuridica, settori economici (Ateco 4 cifre) - ripartizioni | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_4` | Imprese e addetti (Ent) - Forma giuridica, settori economici (Ateco 3 cifre) - regioni | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_5` | Imprese e addetti (Ent) - Forma giuridica, settori economici (Ateco 2 cifre) , classe di addetti - ripartizioni | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_6` | Imprese e addetti appartenenti ad un gruppo (Ent) - Settori economici (Ateco 1 cifra), classe di addetti - Tipo di relazione | `DICA_ASIAUE1P_ENT` |
| `8_277_DF_DICA_ASIAUE1P_ENT_7` | Imprese e addetti appartenenti ad un gruppo (Ent) - Settori economici (Ateco 1 cifra) - Tipo di relazione - regioni | `DICA_ASIAUE1P_ENT` |
| `DF_BULK_2014TABLES` | Tavole 2014 | `VIRTUALDSD` |
| `DF_BULK_ENTERPRISE` | Imprese - Occupazione dal 2018 al 2024 | `VIRTUALDSD` |
| `DF_BULK_ENT_GEN` | Quota occupazione femminile (parità di genere) 2022 e 2023 | `VIRTUALDSD` |
| `DF_BULK_ENT_PERS_EMPL` | Tavole aggiuntive per imprese e addetti_1997_2011 | `VIRTUALDSD` |
| `DF_BULK_LOCALUNITS` | Unità locali - Occupazione dal 2018 al 2024 | `VIRTUALDSD` |

#### Ricerca e Sviluppo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `6_20_DF_DCSP_RS_1` | Spesa (% sul Pil) | `DCSP_RS` |
| `6_20_DF_DCSP_RS_10` | Addetti per titolo di studio | `DCSP_RS` |
| `6_20_DF_DCSP_RS_11` | Addetti per disciplina scientifica | `DCSP_RS` |
| `6_20_DF_DCSP_RS_12` | Addetti delle imprese per settore economico (Ateco 2 cifre) | `DCSP_RS` |
| `6_20_DF_DCSP_RS_13` | Addetti - reg. | `DCSP_RS` |
| `6_20_DF_DCSP_RS_14` | Spesa delle imprese per settore utilizzatore | `DCSP_RS` |
| `6_20_DF_DCSP_RS_15` | Spesa in R&S intra-muros delle imprese per controllo societario | `DCSP_RS` |
| `6_20_DF_DCSP_RS_2` | Stanziamenti delle amministrazioni centrali e locali | `DCSP_RS` |
| `6_20_DF_DCSP_RS_3` | Spesa per tipo di ricerca | `DCSP_RS` |
| `6_20_DF_DCSP_RS_4` | Spesa per fonte di finanziamento | `DCSP_RS` |
| `6_20_DF_DCSP_RS_5` | Spesa per disciplina scientifica | `DCSP_RS` |
| `6_20_DF_DCSP_RS_6` | Spesa per tipo di costi sostenuti | `DCSP_RS` |
| `6_20_DF_DCSP_RS_7` | Spesa - reg. | `DCSP_RS` |
| `6_20_DF_DCSP_RS_8` | Spesa delle imprese per classe di addetti | `DCSP_RS` |
| `6_20_DF_DCSP_RS_9` | Spesa delle imprese per settore economico (Ateco 2 cifre) | `DCSP_RS` |

#### ICT nelle imprese con almeno 10 addetti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `6_39_DF_DCSP_ICT_1` | Principali indicatori | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_10` | Intelligenza Artificiale | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_11` | Robotica e stampa 3d | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_12` | Tecnologie per l'organizzzazione interna, di filiera e internet delle cose | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_13` | Sicurezza informatica | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_14` | Competenze e formazione in ICT | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_15` | Indicatori Industria 4.0 - aree tecnologiche di acquisto | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_16` | Indicatori Industria 4.0 - fattori di digitalizzazione | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_17` | Indicatori DESI | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_18` | ICT nelle imprese - rip | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_19` | ICT nelle imprese - reg | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_2` | Connessione e utilizzo di internet, sito web | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_20` | ICT e ambiente | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_3` | Social media | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_4` | Commercio elettronico | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_5` | Vendite on-line | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_6` | Acquisti on-line | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_7` | Fatturazione elettronica | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_8` | Cloud Computing | `DCSP_ICT` |
| `6_39_DF_DCSP_ICT_9` | Analisi di dati e Big Data | `DCSP_ICT` |

#### Innovazione nelle imprese con almeno 10 addetti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `6_471_DF_DCSP_LACIS_1` | Innovazione nelle imprese con almeno 10 addetti - Principali dati | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_10` | Mercato di riferimento e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_11` | Mercato di riferimento e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_12` | Addetti laureati e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_13` | Addetti laureati e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_14` | Implementazione dell'attività innovativa di prodotto e/o processo e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_15` | Implementazione dell'attività innovativa di prodotto e/o processo e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_16` | Tipo di finanziamento e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_17` | Tipo di finaziamento e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_18` | Tipo di innovazione di prodotto/processo introdotta e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_19` | Tipo di innovazione di prodotto/processo introdotta e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_2` | Tipo di attività innovativa e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_20` | Metodi di sviluppo dell'innovazione di prodotto/processo e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_21` | Metodi di sviluppo dell'innovazione di prodotto/processo e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_22` | Fatturato derivante da nuovi prodotti e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_23` | Fatturato derivante da nuovi prodotti e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_24` | Tipo di spesa per l'innovazione e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_25` | Tipo di spesa per l'innovazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_26` | Localizzazione del partner della cooperazione e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_27` | Localizzazione del partner della cooperazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_28` | Tipo di partner della cooperazione e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_29` | Tipo di partner della cooperazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_3` | Tipo di attività innovativa e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_30` | Dati regionali | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_31` | Approfondimenti sui dati regionali | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_32` | Strategie aziendali e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_33` | Strategie aziendali e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_34` | Tipi di prodotti e servizi venduti e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_35` | Tipi di prodotti e servizi venduti e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_36` | Forme di tutela della proprietà industriale e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_37` | Forme di tutela della proprietà industriale e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_38` | Tecnologia, servizi tecnici e conoscenze acquisite e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_39` | Tecnologia, servizi tecnici e conoscenze acquisite e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_4` | Età dell'impresa e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_40` | Pratiche di organizzazione del lavoro e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_41` | Pratiche di organizzazione del lavoro e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_5` | Età dell'impresa e classe di addetti e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_6` | Impatto degli interventi legislativo-normativi e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_67` | Benefici ambientali (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_68` | Benefici ambientali e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_69` | Fattori ambientali (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_7` | Impatto degli interventi legislativo-normativi e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_70` | Fattori ambientali e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_71` | Conseguenze dell'emergenza sanitaria COVID-19 e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_72` | Conseguenze dell'emergenza sanitaria COVID-19 (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_73` | Conseguenze dell'emergenza sanitaria COVID-19 su spese per innovazione e fatturato e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_74` | Conseguenze dell'emergenza sanitaria COVID-19 su spese per innovazione e fatturato (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_75` | Cambiamento climatico e classe di addetti | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_76` | Cambiamento climatico (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_8` | Fattori che hanno scoraggiato attività di innovazione e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_DF_DCSP_LACIS_9` | Fattori che hanno scoraggiato attività di innovazione e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_1` | Innovazione nelle imprese con almeno 10 addetti - Serie storica - fino al 2020 - Principali dati | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_10` | Mercato di riferimento e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_11` | Mercato di riferimento e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_12` | Addetti laureati e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_13` | Addetti laureati e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_14` | Implementazione dell'attività innovativa di prodotto e/o processo e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_15` | Implementazione dell'attività innovativa di prodotto e/o processo e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_16` | Tipo di finanziamento e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_17` | Tipo di finaziamento e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_18` | Tipo di innovazione di prodotto/processo introdotta e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_19` | Tipo di innovazione di prodotto/processo introdotta e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_2` | Tipo di attività innovativa e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_20` | Metodi di sviluppo dell'innovazione di prodotto/processo e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_21` | Metodi di sviluppo dell'innovazione di prodotto/processo e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_22` | Fatturato derivante da nuovi prodotti e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_23` | Fatturato derivante da nuovi prodotti e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_24` | Tipo di spesa per l'innovazione e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_25` | Tipo di spesa per l'innovazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_26` | Localizzazione del partner della cooperazione e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_27` | Localizzazione del partner della cooperazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_28` | Tipo di partner della cooperazione e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_29` | Tipo di partner della cooperazione e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_3` | Tipo di attività innovativa e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_30` | Dati regionali | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_31` | Approfondimenti sui dati regionali | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_32` | Strategie aziendali e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_33` | Strategie aziendali e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_34` | Tipi di prodotti e servizi venduti e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_35` | Tipi di prodotti e servizi venduti e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_36` | Forme di tutela della proprietà industriale e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_37` | Forme di tutela della proprietà industriale e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_38` | Tecnologia, servizi tecnici e conoscenze acquisite e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_39` | Tecnologia, servizi tecnici e conoscenze acquisite e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_4` | Età dell'impresa e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_40` | Pratiche di organizzazione del lavoro e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_41` | Pratiche di organizzazione del lavoro e settori economici (Ateco 2 cifre) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_5` | Età dell'impresa e classe di addetti e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_6` | Impatto degli interventi legislativo-normativi e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_7` | Impatto degli interventi legislativo-normativi e classe di addetti | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_8` | Fattori che hanno scoraggiato attività di innovazione e settori economici (Ateco 2 digit) | `DCSP_LACIS` |
| `6_471_TS_DF_DCSP_LACIS_9` | Fattori che hanno scoraggiato attività di innovazione e classe di addetti | `DCSP_LACIS` |

#### Clima di fiducia delle imprese

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `6_64_DF_DCSC_IESI_1` | Clima di fiducia delle imprese - media pesata di indici in base 2010=100 | `DCSC_IESI` |
| `6_64_DF_DCSC_IESI_2` | Clima di fiducia delle imprese - media pesata di indici in base 2021=100 | `DCSC_IESI` |

#### Indicatori del sistema integrato dei registri statistici

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_DIPS_SIR_IND_TERR_DRT` | Nota metodologica - imprese | `VIRTUALDSD` |
| `DF_BULK_DIPS_SIR_IND_TERR_DRT_OCC_RBI` | Nota metodologica - occupazione nelle imprese | `VIRTUALDSD` |
| `DF_DIPS_SIR_IND_TERR_DRT_MUN_1` | Indicatori e territorio | `DIPS_SIR_IND_TERR_DRT` |
| `DF_DIPS_SIR_IND_TERR_DRT_MUN_2` | Indicatori per singolo territorio | `DIPS_SIR_IND_TERR_DRT` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_1` | Indicatori e territorio (addetti - imprese) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_2` | Indicatori per singolo territorio (addetti - imprese) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_3` | Indicatori e territorio (indipendenti) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_4` | Indicatori per singolo territorio (indipendenti) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_5` | Indicatori e territorio (dipendenti) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_MUN_6` | Indicatori per singolo territorio (dipendenti) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_SLL_1` | Indicatori per Sistemi Locali del Lavoro (SLL) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_OCC_RBI_SLL_2` | Indicatori per singolo Sistema Locale del Lavoro (SLL) | `DIPS_SIR_IND_TERR_DRT_OCC_RBI` |
| `DF_DIPS_SIR_IND_TERR_DRT_SLL_1` | Indicatori per Sistemi Locali del Lavoro (SLL) | `DIPS_SIR_IND_TERR_DRT` |
| `DF_DIPS_SIR_IND_TERR_DRT_SLL_2` | Indicatori per singolo Sistema Locale del Lavoro (SLL) | `DIPS_SIR_IND_TERR_DRT` |

### Cultura, comunicazione, viaggi (`Z0830COM`): 315 dataflow

#### Musei ed istituzioni similari - comuni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_1004_DF_DCIS_MUSVIS_COM_1` | Musei ed istituzioni similari - comuni | `DCIS_MUSVIS_COM` |

#### Internet: accesso e tipo di utilizzo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_130_DF_DCCV_ICT_1` | Famiglie e accesso ad internet | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_10` | Tipo di acquisti e ordini | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_11` | Tipo di acquisti e ordini - reg. e tipo di comune | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_2` | Famiglie e accesso ad internet - reg. e tipo comune | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_3` | Famiglie e tipo di connessione - reg. e tipo di comune | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_4` | Attività svolte su internet | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_5` | Attività svolte su internet - reg. e tipo di comune | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_6` | Interazioni con la PA | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_7` | Interazione con la PA - reg. e tipo di comune | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_8` | Acquisti o ordini | `DCCV_ICT` |
| `60_130_DF_DCCV_ICT_9` | Acquisti o ordini - reg. e tipo di comune | `DCCV_ICT` |

#### Musei ed istituzioni similari

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_195_DF_DCIS_MUSVIS_1` | Musei ed istituzioni similari - Principali dati | `DCIS_MUSVIS` |
| `60_195_DF_DCIS_MUSVIS_2` | Appartenenza a circuito museale | `DCIS_MUSVIS` |
| `60_195_DF_DCIS_MUSVIS_3` | Tipo di gestione e accesso gratuito | `DCIS_MUSVIS` |
| `60_195_DF_DCIS_MUSVIS_4` | Periodo di apertura | `DCIS_MUSVIS` |
| `60_195_DF_DCIS_MUSVIS_5` | Tipo di servizi e dotazioni | `DCIS_MUSVIS` |

#### Archivi di stato

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_3_DF_DCIS_ARCHIVIST_1` | Attività svolte | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_2` | Superficie per destinazione di uso | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_3` | Tipologia di materiale conservato | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_4` | Utenti per motivo | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_5` | Ricerche per tipologia | `DCIS_ARCHIVIST` |
| `DF_BULK_STATEARCHI` | Archivi di stato 2008 | `VIRTUALDSD` |

#### Biblioteche pubbliche statali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_41_DF_DCIS_BIBLIOT_1` | Biblioteche pubbliche statali - Principali dati | `DCIS_BIBLIOT` |
| `60_41_DF_DCIS_BIBLIOT_2` | Prestiti per tipo di richiedente | `DCIS_BIBLIOT` |
| `60_41_DF_DCIS_BIBLIOT_3` | Personale impiegato | `DCIS_BIBLIOT` |
| `DF_BULK_STATEOWNED` | Biblioteche pubbliche statali serie 1985-2008 | `VIRTUALDSD` |

#### Tempo libero, sport e partecipazione culturale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_50_DF_DCCV_CTL_PERSONE_1` | Persone di 3 anni e più per pratica sportiva - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_10` | Persone di 3 anni e più che hanno guardato programmi televisivi per dispositivo utilizzato per guardare programmi televisivi - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_100` | Persone di 3 anni e più che praticano sport per frequenza, periodo dell’anno, utilizzo di internet e ausilio di un trainer - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_101` | Persone di 3 anni e più che praticano sport per luogo della pratica sportiva - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_102` | Persone di 15 anni e più che praticano sport per luogo della pratica sportiva - sesso e condizione occupazionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_103` | Persone di 25 anni e più che praticano sport per per luogo della pratica sportiva- sesso, classe di età e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_104` | Persone di 3 anni e più che praticano sport per luogo della pratica sportiva - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_105` | Persone di 3 anni e più per motivi della pratica e della non pratica sportiva - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_106` | Persone di 15 anni e più per motivi della pratica e della non pratica sportiva - sesso e condizione occupazionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_107` | Persone di 25 anni e più per motivi della pratica e della non pratica sportiva - sesso, classe di età e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_108` | Persone di 3 anni e più per motivi della pratica e della non pratica sportiva - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_109` | Persone di 3 anni e più per tipo di sport praticato - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_11` | Persone di 15 anni e più che hanno guardato programmi televisivi per dispositivo utilizzato per guardare programmi televisivi - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_12` | Persone di 25 anni e più che hanno guardato programmi televisivi per dispositivo utilizzato per guardare programmi televisivi - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_13` | Persone di 3 anni e più per tipo di piattaforma utilizzata per guardare programmi o contenuti televisivi - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_14` | Persone di 3 anni e più per tipo di piattaforma utilizzata per guardare programmi o contenuti televisivi - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_15` | Persone di 15 anni e più per tipo di piattaforma utilizzata per guardare programmi o contenuti televisivi - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_16` | Persone di 25 anni e più per tipo di piattaforma utilizzata per guardare programmi o contenuti televisivi - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_17` | Persone di 3 anni e più che hanno ascoltato la radio per dispositivo utilizzato per l'ascolto della radio - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_18` | Persone di 3 anni e più che hanno ascoltato la radio per dispositivo utilizzato per l'ascolto della radio - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_19` | Persone di 15 anni e più che hanno ascoltato la radio per dispositivo utilizzato per l'ascolto della radio - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_2` | Persone di 15 anni e più per pratica sportiva - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_20` | Persone di 25 anni e più che hanno ascoltato la radio per dispositivo utilizzato per l'ascolto della radio - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_21` | Lettori di quotidiani di 11 anni e più per tipo di supporto - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_22` | Lettori di quotidiani di 11 anni e più per tipo di supporto - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_23` | Lettori di quotidiani di 15 anni e più per tipo di supporto - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_24` | Lettori di quotidiani di 25 anni e più per tipo di supporto - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_25` | Lettori di quotidiani di 11 anni e più per frequenza settimanale di lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_26` | Lettori di quotidiani di 11 anni e più per frequenza settimanale di lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_27` | Lettori di quotidiani di 15 anni e più per frequenza settimanale di lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_28` | Lettori di quotidiani di 25 anni e più per frequenza settimanale di lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_29` | Lettori di quotidiani di 11 anni e più per tempo dedicato alla lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_3` | Persone di 25 anni e più per pratica sportiva - sesso, età e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_30` | Lettori di quotidiani di 11 anni e più per tempo dedicato alla lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_31` | Lettori di quotidiani di 15 anni e più per tempo dedicato alla lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_32` | Lettori di quotidiani di 25 anni e più per tempo dedicato alla lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_33` | Lettori di quotidiani di 11 anni e più per luogo abituale di lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_34` | Lettori di quotidiani di 11 anni e più per luogo abituale di lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_35` | Lettori di quotidiani di 15 anni e più per luogo abituale di lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_36` | Lettori di quotidiani di 25 anni e più per luogo abituale di lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_37` | Non lettori di quotidiani di 11 anni e più per motivi della mancata lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_38` | Non lettori di quotidiani di 11 anni e più per motivi della mancata lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_39` | Non lettori di quotidiani di 15 anni e più per motivi della mancata lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_4` | Persone di 3 anni e più per pratica sportiva - regione, ripartizione geografica e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_40` | Non lettori di quotidiani di 25 anni e più per motivi della mancata lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_41` | Lettori di riviste settimanali di 11 anni e più per tipo di supporto - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_42` | Lettori di riviste settimanali di 11 anni e più per tipo di supporto - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_43` | Lettori di riviste settimanali di 15 anni e più per tipo di supporto - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_44` | Lettori di riviste settimanali di 25 anni e più per tipo di supporto - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_45` | Non lettori di riviste settimanali di 11 anni e più per motivi della mancata lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_46` | Non lettori di riviste settimanali di 11 anni e più per motivi della mancata lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_47` | Non lettori di riviste settimanali di 15 anni e più per motivi della mancata lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_48` | Non lettori di riviste settimanali di 25 anni e più per motivi della mancata lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_49` | Lettori di periodici non settimanali di 11 anni e più per tipo di supporto - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_5` | Persone di 3 anni e più per modalità di fruizione di programmi e contenuti televisivi - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_50` | Lettori di periodici non settimanali di 11 anni e più per tipo di supporto - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_51` | Lettori di periodici non settimanali di 15 anni e più per tipo di supporto - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_52` | Lettori di periodici non settimanali di 25 anni e più per tipo di supporto - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_53` | Non lettori di periodici non settimanali di 11 anni e più per motivi della mancata lettura - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_54` | Non lettori di periodici non settimanali di 11 anni e più per motivi della mancata lettura - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_55` | Non lettori di periodici non settimanali di 15 anni e più per motivi della mancata lettura - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_56` | Non lettori di periodici non settimanali di 25 anni e più per motivi della mancata lettura - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_57` | Persone di 14 anni e più per fonti utilizzate per tenersi aggiornati - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_58` | Persone di 14 anni e più per fonti utilizzate per tenersi aggiornati - ripartizione geografica | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_59` | Persone di 25 anni e più per fonti utilizzate per tenersi aggiornati - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_6` | Persone di 3 anni e più per modalità di fruizione di programmi e contenuti televisivi - ripartizione geografica, regione e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_7` | Persone di 15 anni e più per modalità di fruizione di programmi e contenuti televisivi - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_8` | Persone di 25 anni e più per modalità di fruizione di programmi e contenuti televisivi - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_84` | Persone di 6 anni e più per la lingua e dialetto abitualmente usata in diversi contesti relazionali - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_85` | Persone di 6 anni e più per la lingua e dialetto abitualmente usata in diversi contesti relazionali - ripartizione geografica e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_86` | Persone di 25 anni e più per la lingua e dialetto abitualmente usata in diversi contesti relazionali - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_87` | Persone di 15 anni e più per la lingua e dialetto abitualmente usata in diversi contesti relazionali - condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_88` | Persone di 6 anni e più per lingua imparata e parlata per prima - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_89` | Persone di 6 anni e più per lingua imparata e parlata per prima - ripartizione geografica e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_9` | Persone di 3 anni e più che hanno guardato programmi televisivi per dispositivo utilizzato per guardare programmi televisivi - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_90` | Persone di 25 anni e più per lingua imparata e parlata per prima - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_91` | Persone di 15 anni e più per lingua imparata e parlata per prima - condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_93` | Persone di 6 anni e più che conoscono almeno una lingua straniera per livello di conoscenza - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_94` | Persone di 6 anni e più che conoscono almeno una lingua straniera per livello di conoscenza - ripartizione geografica e tipo di comune | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_95` | Persone di 25 anni e più che conoscono almeno una lingua straniera per livello di conoscenza - sesso e titolo di studio | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_96` | Persone di 15 anni e più che conoscono almeno una lingua straniera per livello di conoscenza - condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_97` | Persone di 3 anni e più che praticano sport per frequenza, periodo dell’anno, utilizzo di internet e ausilio di un trainer - sesso e classe di età | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_98` | Persone di 15 anni e più che praticano sport per frequenza, periodo dell’anno, utilizzo di internet e ausilio di un trainer - sesso e condizione professionale | `DCCV_CTL_PERSONE` |
| `60_50_DF_DCCV_CTL_PERSONE_99` | Persone di 25 anni e più che praticano sport per frequenza, periodo dell’anno, utilizzo di internet e ausilio di un trainer - sesso, età e titolo di studio | `DCCV_CTL_PERSONE` |

#### Opere librarie pubblicate

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `61_69_DF_DCIS_PUBBLICATE3_1` | Opere librarie pubblicate - Principali dati | `DCIS_PUBBLICATE3` |
| `61_69_DF_DCIS_PUBBLICATE3_2` | Prezzo e copie stampate | `DCIS_PUBBLICATE3` |
| `DF_BULK_PUBLISHEDB` | Opere librarie pubblicate serie 1984-2009 | `VIRTUALDSD` |

#### Viaggi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `68_1220_DF_DCCV_VIAGGI_ORG_1` | Prenotazione dell'alloggio | `DCCV_VIAGGI_ORG` |
| `68_1220_DF_DCCV_VIAGGI_ORG_2` | Prenotazione del trasporto | `DCCV_VIAGGI_ORG` |
| `68_1220_DF_DCCV_VIAGGI_ORG_3` | Prenotazione via internet | `DCCV_VIAGGI_ORG` |
| `68_1220_DF_DCCV_VIAGGI_ORG_4` | Prenotazione dell'alloggio via internet | `DCCV_VIAGGI_ORG` |
| `68_1220_DF_DCCV_VIAGGI_ORG_5` | Prenotazione del trasporto via internet | `DCCV_VIAGGI_ORG` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_1` | Vacanze | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_2` | Vacanze di 4 notti e più | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_3` | Vacanze di piacere/svago - dati annuali | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_4` | Vacanze di piacere/svago - dati trimestrali | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_5` | Vacanze di piacere/svago per luogo di destinazione | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_6` | Vacanze di piacere /svago per durata | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_7` | Viaggi di lavoro | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_8` | Viaggi culturali - dati trimestrali | `DCCV_VIAGGI_CAPI_2` |
| `68_1221_DF_DCCV_VIAGGI_CAPI_2_9` | Viaggi culturali per tipo di attività | `DCCV_VIAGGI_CAPI_2` |
| `68_161_DF_DCCV_TURANN_NO_TURAN_CAPI_1` | Persone di 15 anni e più non andate in vacanza | `DCCV_TURANN_NO_TURAN_CAPI` |
| `68_161_DF_DCCV_TURANN_NO_TURAN_CAPI_2` | Persone andate in vacanza | `DCCV_TURANN_NO_TURAN_CAPI` |
| `68_265_DF_DCCV_VIAGGI_SPESE_CAPI_1` | Viaggi in totale | `DCCV_VIAGGI_SPESE_CAPI` |
| `68_265_DF_DCCV_VIAGGI_SPESE_CAPI_2` | Vacanze | `DCCV_VIAGGI_SPESE_CAPI` |
| `68_265_DF_DCCV_VIAGGI_SPESE_CAPI_3` | Tipo di alloggio | `DCCV_VIAGGI_SPESE_CAPI` |
| `68_338_DF_DCCV_ESC_CAPI_1` | Dati trimestrali | `DCCV_ESC_CAPI` |
| `68_338_DF_DCCV_ESC_CAPI_2` | Motivo prevalente | `DCCV_ESC_CAPI` |
| `68_338_DF_DCCV_ESC_CAPI_3` | Mezzo di trasporto prevalente | `DCCV_ESC_CAPI` |
| `68_338_DF_DCCV_ESC_CAPI_4` | Regione di destinazione | `DCCV_ESC_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_1` | Viaggiatori per 100 residenti | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_2` | Sesso | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_3` | Classe di età | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_4` | Condizione professionale | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_5` | Destinazione | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_6` | Residenza | `DCCV_TURISTI_CAPI` |
| `68_356_DF_DCCV_TURISTI_CAPI_7` | Viaggiatori per lavoro | `DCCV_TURISTI_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_1` | Pernottamenti in Italia e regione di destinazione | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_2` | Pernottamenti all'estero e paese di destinazione | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_3` | Destinazione e tipo di viaggio | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_4` | Sesso e classe di età | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_5` | Condizione professionale | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_6` | Destinazione e residenza | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_7` | Destinazione e tipo di alloggio | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_8` | N. medio notti in viaggio | `DCCV_TURNOT_CAPI` |
| `68_357_DF_DCCV_TURNOT_CAPI_9` | Notti di vacanza per 1.000 residenti (medie giornaliere) | `DCCV_TURNOT_CAPI` |
| `68_359_DF_DCCV_VIAGGI_RES_1` | Viaggi per sesso, classe di età della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_10` | Viaggi per sesso e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_11` | Viaggi per classe di età e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_12` | Viaggi per tipologia del viaggio e residenza della persona che ha viaggiato. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_13` | Viaggi per tipologia del viaggio, residenza della persona che ha viaggiato e destinazione. Dati percentuali sul totale dei viaggi dello stesso tipo e con la stessa destinazione - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_14` | Viaggi per sesso, classe di età e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo effettuati da persone con le stesse caratteristiche - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_15` | Viaggi per destinazione e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo e con la stessa area geografica di provenienza della persona che ha viaggiato - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_16` | Viaggi delle persone di 15 anni e più per condizione e posizione nella professione della persona che ha viaggiato e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_17` | Viaggi di vacanza per durata della vacanza, principale mezzo di trasporto e residenza della persona che ha viaggiato. Dati percentuali sul totale delle vacanze della stessa durata e area geografica di provenienza della persona che ha viaggiato - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_18` | Viaggi di vacanza per durata della vacanza, principale alloggio e residenza della persona che ha viaggiato. Dati percentuali sul totale delle vacanze della stessa durata e area geografica di provenienza della persona che ha viaggiato - Livello ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_2` | Viaggi per residenza della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_3` | Viaggi per tipologia del viaggio, residenza della persona che ha viaggiato e destinazione. Dati assoluti (in migliaia) - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_4` | Viaggi per residenza della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) - Tipologia comunale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_5` | Viaggi delle persone di 15 anni e più per condizione e posizione nella professione della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_6` | Viaggi di vacanza per durata della vacanza, principale mezzo di trasporto e residenza della persona che ha viaggiato. Dati assoluti (in migliaia) - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_7` | Viaggi di vacanza per durata della vacanza, principale tipo di alloggio e residenza della persona che ha viaggiato. Dati assoluti (in migliaia) - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_8` | Viaggi per residenza della persona che ha viaggiato e tipologia del viaggio. Dati percentuali sul totale dei viaggi con la stessa area di provenienza della persona che ha viaggiato - Livello Ripartizionale | `DCCV_VIAGGI_RES` |
| `68_359_DF_DCCV_VIAGGI_RES_9` | Viaggi per residenza della persona che ha viaggiato e tipologia del viaggio. Dati percentuali sul totale dei viaggi con la stessa area di provenienza della persona che ha viaggiato - Tipologia comunale | `DCCV_VIAGGI_RES` |
| `68_365_DF_DCCV_VIAGGI_1` | Vacanze per motivo prevalente e durata. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_10` | Vacanze per motivo prevalente | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_11` | Vacanze di 4 notti e più | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_12` | Vacanze di piacere (fino al 2012) | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_13` | Vacanze di piacere per destinazione (v.p. dal 2013) | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_14` | Viaggi di lavoro per motivo prevalente | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_2` | Vacanze per motivo prevalente e durata. Dati percentuali sul totale delle vacanze della stessa durata - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_3` | Vacanze di 4 notti e più per trimestre e classe di durata. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_4` | Vacanze di 4 notti e più per trimestre e classe di durata. Dati percentuali sul totale delle vacanze di 4 e più notti nel periodo di riferimento - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_5` | Vacanze di piacere/svago per tipo di vacanza e durata. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_6` | Vacanze di piacere/svago per tipo di vacanza e durata. Dati percentuali sul totale delle vacanze della stessa durata - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_7` | Viaggi di piacere/svago per tipo di luogo e destinazione principale. Dati per 100 viaggi nella stessa destinazione - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_8` | Viaggi di lavoro per motivo prevalente. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI` |
| `68_365_DF_DCCV_VIAGGI_9` | Viaggi di lavoro per motivo prevalente. Dati percentuali sul totale dei viaggi di lavoro - Livello Nazionale | `DCCV_VIAGGI` |
| `68_370_DF_DCCV_NON_TURISTI_1` | Persone che non hanno viaggiato per vacanza per motivo prevalente e trimestre. Dati assoluti (in migliaia) - Livello nazionale | `DCCV_NON_TURISTI` |
| `68_370_DF_DCCV_NON_TURISTI_2` | Persone che non hanno viaggiato per vacanza per motivo prevalente e trimestre. Dati percentuali - Livello nazionale | `DCCV_NON_TURISTI` |
| `68_370_DF_DCCV_NON_TURISTI_3` | Motivo prevalente | `DCCV_NON_TURISTI` |
| `68_371_DF_DCCV_TURISTI_1` | Persone che hanno viaggiato per tipologia del viaggio, destinazione e trimestre. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_10` | Occupati di 15 anni e più che hanno viaggiato per lavoro per trimestre. Dati assoluti (in migliaia) - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_11` | Occupati di 15 anni e più che hanno viaggiato per lavoro per sesso e trimestre. Dati per 100 abitanti con le stesse caratteristiche - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_12` | Occupati di 15 anni e più che hanno viaggiato per lavoro per trimestre. Dati per 100 abitanti con le stesse caratteristiche - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_13` | Persone di 15 anni e più che hanno viaggiato per tipologia del viaggio, condizione professionale e trimestre. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_14` | Persone di 15 anni e più che hanno viaggiato per tipologia del viaggio, condizione professionale e trimestre. Dati per 100 abitanti con le stesse caratteristiche - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_15` | Persone che hanno viaggiato. Media annuale. Dati per 100 abitanti - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_16` | Persone di 15 anni e più occupate che hanno viaggiato per lavoro. Media annuale. Dati assoluti (in migliaia) - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_17` | Persone di 15 anni e più occupate che hanno viaggiato per lavoro. Media annuale. Dati per 100 abitanti con le stesse caratteristiche - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_18` | Tipologia del viaggio e destinazione | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_19` | Tipologia del viaggio e sesso | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_2` | Persone che hanno viaggiato per tipologia del viaggio, sesso e trimestre. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_20` | Tipologia del viaggio e classe di età | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_21` | Tipologia del viaggio e condizione professionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_22` | Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_23` | Valori medi | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_24` | Sesso | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_25` | Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_26` | Valori medi | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_3` | Persone che hanno viaggiato per tipologia del viaggio, classe di età e trimestre. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_4` | Persone che hanno viaggiato per tipologia del viaggio e trimestre. Dati assoluti (in migliaia) - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_5` | Persone che hanno viaggiato per tipologia del viaggio, destinazione e trimestre. Dati per 100 abitanti - Livello nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_6` | Persone che hanno viaggiato per tipologia del viaggio e trimestre - Dati per 100 abitanti - Livello ripartizionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_7` | Persone che hanno viaggiato per tipologia del viaggio, sesso e trimestre. Dati per 100 abitanti con le stesse caratteristiche - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_8` | Persone che hanno viaggiato per tipologia del viaggio, classe di età e trimestre. Dati per 100 abitanti con le stesse caratteristiche - Livello Nazionale | `DCCV_TURISTI` |
| `68_371_DF_DCCV_TURISTI_9` | Occupati di 15 anni e più che hanno viaggiato per lavoro per sesso e trimestre. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURISTI` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_1` | Viaggi per trimestre, destinazione principale e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_10` | Viaggi di vacanza e di lavoro per destinazione principale e alloggio prevalente. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_11` | Viaggi per trimestre e tipologia del viaggio. Dati percentuali sul totale dei viaggi effettuati nello stesso periodo- Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_12` | Viaggi per destinazione principale e organizzazione. Dati percentuali sul totale dei viaggi con la stessa destinazione - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_13` | Viaggi per anno, mese di inizio e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_14` | Viaggi per destinazione principale e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_15` | Viaggi per organizzazione dell'alloggio e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_16` | Viaggi per organizzazione del trasporto e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_17` | Viaggi con prenotazione tramite internet per tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_18` | Viaggi per destinazione principale, organizzazione e tipologia del viaggio. Dati percentuali sul totale dei viaggi dello stesso tipo e con la stessa destinazione - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_19` | Viaggi di vacanza e di lavoro per destinazione principale, principale mezzo di trasporto. Dati percentuali sul totale dei viaggi dello stesso tipo e con la stessa destinazione - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_2` | Viaggi per anno, mese di inizio e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_20` | Viaggi di vacanza e di lavoro per destinazione principale e alloggio prevalente. Dati percentuali sul totale dei viaggi dello stesso tipo e con la stessa destinazione - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_21` | Viaggi all'estero per paese di destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_22` | Viaggi all'estero per paese di destinazione e tipologia del viaggio.. Dati percentuali sul totale dei viaggi all'estero dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_23` | Viaggi in Italia per regione di destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_24` | Viaggi in Italia per regione di destinazione e tipologia del viaggio. Dati percentuali sul totale dei viaggi in Italia dello stesso tipo - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_25` | Viaggi medi procapite per ripartizione geografica | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_3` | Viaggi per destinazione principale e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_4` | Viaggi per destinazione principale, organizzazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_5` | Viaggi per destinazione principale e organizzazione. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_6` | Viaggi per organizzazione dell'alloggio e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_7` | Viaggi per organizzazione del trasporto e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_8` | Viaggi con prenotazione tramite internet per tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_380_DF_DCCV_VIAGGI_CHARACT_9` | Viaggi di vacanza e di lavoro per destinazione principale, principale mezzo di trasporto. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_VIAGGI_CHARACT` |
| `68_381_DF_DCCV_TURNOT_1` | Notti per trimestre, destinazione principale e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_10` | Notti per destinazione e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggi dello stesso tipo - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_11` | Notti per destinazione principale, alloggio prevalente e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggio dello stesso tipo e con la stessa destinazione - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_12` | Notti per destinazione e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggio dello stesso tipo e con la stessa destinazione - Livello Ripartizionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_13` | Notti per destinazione e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggio dello stesso tipo e con la stessa area geografica di provenienza della persona che ha viaggiato - Livello Ripartizionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_14` | Notti per sesso, classe di età della persona che ha viaggiato e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggio dello stesso tipo effettuati da persone dello stesso sesso - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_15` | Notti in Italia per regione di destinazione e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggi in Italia dello stesso tipo - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_16` | Notti all'estero per paese di destinazione e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggi all'estero dello stesso tipo - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_17` | Notti delle persone di 15 anni e più per condizione e posizione nella professione della persona che ha viaggiato e tipologia del viaggio. Dati percentuali sul totale delle notti in viaggi dello stesso tipo - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_18` | Durata media del viaggio per trimestre, destinazione principale e tipologia del viaggio - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_19` | Presenze turistiche medie giornaliere di vacanza in Italia per ripartizione geografica di destinazione e trimestre. Dati per 1000 residenti - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_2` | Notti per destinazione principale, alloggio prevalente e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_3` | Notti per destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_4` | Notti per sesso, classe di età della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_5` | Notti per destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Ripartizionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_6` | Notti in Italia per regione di destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_7` | Notti all'estero per paese di destinazione e tipologia del viaggio. Dati assoluti (in migliaia) - Livello Nazionale | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_8` | Notti delle persone di 15 anni e più per condizione e posizione nella professione della persona che ha viaggiato e tipologia del viaggio. Dati assoluti (in migliaia) | `DCCV_TURNOT` |
| `68_381_DF_DCCV_TURNOT_9` | Notti di vacanza e lavoro per trimestre. Dati percentuali sul totale delle notti in viaggio - Livello Nazionale | `DCCV_TURNOT` |
| `68_697_DF_DCCV_VIAGGI_CAPI_1` | Vacanze | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_2` | Vacanze di 4 notti e più | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_3` | Vacanze di piacere/svago - dati annuali | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_4` | Vacanze di piacere/svago - dati trimestrali | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_5` | Vacanze di piacere/svago per luogo di destinazione | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_6` | Vacanze di piacere /svago per durata | `DCCV_VIAGGI_CAPI` |
| `68_697_DF_DCCV_VIAGGI_CAPI_7` | Viaggi di lavoro | `DCCV_VIAGGI_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_1` | Destinazione - dati trimestrali | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_10` | Regione di destinazione | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_11` | Paese estero di destinazione | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_12` | Viaggi procapite | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_2` | Alloggio e destinazione | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_3` | Mezzo di trasporto e destinazione | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_4` | Tipo di prenotazione e viaggio in Italia o all'estero (fino al 2018) | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_5` | Tipo di prenotazione e destinazione (fino al 2018) | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_6` | Prenotazione dell'alloggio | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_7` | Prenotazione del trasporto | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_8` | Prenotazione via internet | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_698_DF_DCCV_VIAGGI_CHARACT_CAPI_9` | Mese di inizio | `DCCV_VIAGGI_CHARACT_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_1` | Sesso e classe di età | `DCCV_VIAGGI_RES_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_2` | Condizione professionale | `DCCV_VIAGGI_RES_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_3` | Residenza e destinazione | `DCCV_VIAGGI_RES_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_4` | Residenza e tipo di viaggio | `DCCV_VIAGGI_RES_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_5` | Vacanze - residenza e tipo di alloggio | `DCCV_VIAGGI_RES_CAPI` |
| `68_699_DF_DCCV_VIAGGI_RES_CAPI_6` | Vacanze - residenza e mezzo di trasporto | `DCCV_VIAGGI_RES_CAPI` |
| `68_702_DF_DCCV_TUR_RIC_CAPI_1` | Dati trimestrali | `DCCV_TUR_RIC_CAPI` |
| `68_702_DF_DCCV_TUR_RIC_CAPI_2` | Residenza - rip. | `DCCV_TUR_RIC_CAPI` |
| `83_85_DF_DCCV_AVQ_PERSONE1_201` | Persone andate in vacanza - serie storica | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_202` | Persone andate in vacanza - classe di età | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_203` | Persone andate in vacanza - titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_204` | Persone andate in vacanza - condizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_205` | Persone andate in vacanza - numero di periodi | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_206` | Persone non andate in vacanza - serie storica | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_207` | Persone non andate in vacanza - classe di età | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_208` | Persone non andate in vacanza - titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_209` | Persone non andate in vacanza - condizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_210` | Persone non andate in vacanza - motivi della mancata vacanza | `DCCV_AVQ_PERSONE1` |

#### Spettacoli - tipo di fruitori

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_224` | Spettacoli - dettaglio età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_225` | Spettacoli - sesso, età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_226` | Spettacoli - condizione occupazionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_227` | Spettacoli - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Mass media e libri - tipo di fruitori

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_228` | Tv e radio - sesso, età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_229` | Tv e radio - dettaglio età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_230` | Tv e radio - condizione occupazionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_231` | Tv e radio - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_232` | Quotidiani e libri - sesso, età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_233` | Quotidiani e libri - dettaglio età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_234` | Quotidiani e libri - condizione occupazionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_235` | Quotidiani e libri - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Internet e pc - tipo di utilizzatori

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_236` | Internet - sesso, età titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_237` | Internet - dettaglio età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_238` | Internet - condizione occupazionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_239` | Internet - reg. e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_240` | PC - sesso, età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_241` | PC - dettaglio età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_242` | PC - condizione occupazionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_243` | PC - reg. e tipo di comune | `DCCV_AVQ_PERSONE` |

### Conti nazionali (`DATAWAREHOUSE`): 300 dataflow

#### Conti nazionali - versione 2014

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `162_1058_DF_DCCN_ISTITUZ_QNA_B14_1` | Sequenza dei conti - edizioni ottobre 2014 - giugno 2019 | `DCCN_ISTITUZ_QNA_B141726` |
| `162_1058_DF_DCCN_ISTITUZ_QNA_B14_2` | Indicatori su famiglie e società non finanziarie - edizioni ottobre 2016 - giugno 2019 | `DCCN_ISTITUZ_QNA_B14596388` |
| `162_1058_DF_DCCN_ISTITUZ_QNA_B14_3` | Aggregati destagionalizzati - edizioni ottobre 2018 - giugno 2019 | `DCCN_ISTITUZ_QNA_B14532383` |
| `669_1073_DF_DCCN_IMPAMB1_B14_1` | Categoria di imposta - edizioni dicembre 2014 - ottobre 2018 | `DCCN_IMPAMB1_B14190359` |
| `669_1073_DF_DCCN_IMPAMB1_B14_2` | Unità che corrisponde l'imposta - edizioni dicembre 2014 - ottobre 2018 | `DCCN_IMPAMB1_B1471548` |
| `669_1073_DF_DCCN_IMPAMB1_B14_3` | Gettito corrisposto dalle attività produttive - edizioni dicembre 2014 - ottobre 2018 | `DCCN_IMPAMB1_B14802327` |
| `669_1073_DF_DCCN_IMPAMB1_B14_4` | Classe CEPA - edizioni dicembre 2014 - ottobre 2018 | `DCCN_IMPAMB1_B14162486` |
| `669_1073_DF_DCCN_IMPAMB1_B14_5` | Destinazione del gettito - edizioni dicembre 2014 - ottobre 2018 | `DCCN_IMPAMB1_B14857079` |
| `669_1080_DF_DCCN_CONTIEMATMREV2_B14_1` | Attività produttive - edizioni novembre 2014 - novembre 2018 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1080_DF_DCCN_CONTIEMATMREV2_B14_2` | Famiglie - edizioni novembre 2014 - novembre 2018 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1080_DF_DCCN_CONTIEMATMREV2_B14_3` | Raccordo tra totale NAMEA e totale UNFCCC/CLRTAP - edizioni novembre 2014 - novembre 2018 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1080_DF_DCCN_CONTIEMATMREV2_B14_4` | Intensità della produzione e del valore aggiunto - edizioni novembre 2014 - novembre 2018 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1080_DF_DCCN_CONTIEMATMREV2_B14_5` | Intensità dell'occupazione - edizioni novembre 2014 - novembre 2018 | `DCCN_CONTIEMATMREV2_B14` |
| `669_1081_DF_DCCN_PEFA_B14_1` | Risorse e impieghi, schema di sintesi - edizione dicembre 2018 | `DCCN_PEFA_B14` |
| `669_1081_DF_DCCN_PEFA_B14_2` | Risorse per attività e tipo di flusso - edizione dicembre 2018 | `DCCN_PEFA_B14` |
| `669_1081_DF_DCCN_PEFA_B14_3` | Impieghi per attività e tipo di flusso - edizione dicembre 2018 | `DCCN_PEFA_B14` |
| `669_1081_DF_DCCN_PEFA_B14_4` | Impieghi rilevanti per le emissioni atmosferiche (impieghi da combustione) - edizione dicembre 2018 | `DCCN_PEFA_B14` |
| `669_1081_DF_DCCN_PEFA_B14_5` | Vettori di indicatori chiave sui flussi di energia - edizione dicembre 2018 | `DCCN_PEFA_B14900055` |
| `669_1081_DF_DCCN_PEFA_B14_6` | Tavola di raccordo: consumo di energia - edizione dicembre 2018 | `DCCN_PEFA_B1412761` |
| `669_1113_DF_DCCN_SPESAPROTAMB_B14_1` | Spesa nazionale - edizioni aprile 2018 e gennaio 2019 | `DCCN_SPESAPROTAMB_B14484735` |
| `669_1113_DF_DCCN_SPESAPROTAMB_B14_2` | Aggregati economici per settore istituzionale - edizioni aprile 2018 e gennaio 2019 | `DCCN_SPESAPROTAMB_B14778706` |
| `669_1113_DF_DCCN_SPESAPROTAMB_B14_3` | Investimenti e produzione ausiliaria delle società come produttori ausiliari per attività economica - edizioni aprile 2018 e gennaio 2019 | `DCCN_SPESAPROTAMB_B14587516` |
| `669_1116_DF_DCCN_FLUMAT_B14_1` | Indicatori aggregati - edizioni gennaio 2016 - febbraio 2019 | `DCCN_FLUMAT_B14663073` |
| `669_1116_DF_DCCN_FLUMAT_B14_2` | Estrazione interna di materiali utilizzati - edizioni gennaio 2016 - febbraio 2019 | `DCCN_FLUMAT_B14174910` |
| `669_1116_DF_DCCN_FLUMAT_B14_3` | Scambi con il resto del mondo - edizioni gennaio 2016 - febbraio 2019 | `DCCN_FLUMAT_B14` |
| `669_1119_DF_DCCN_EGSS_B14_1` | Produzione, valore aggiunto, esportazioni - edizione febbraio 2019 | `DCCN_EGSS_B14609003` |
| `669_1119_DF_DCCN_EGSS_B14_2` | Occupazione (unità di lavoro) - edizione febbraio 2019 | `DCCN_EGSS_B14702940` |
| `730_1006_DF_DCCN_SQCN_B14_1` | Sequenza dei conti - edizioni ottobre 2014 - aprile 2019 | `DCCN_SQCN_B14` |
| `730_1047_DF_DCCN_PILN_B14_1` | Prodotto interno lordo e principali componenti - edizioni ottobre 2014 - aprile 2019 | `DCCN_PILN_B14` |
| `730_1048_DF_DCCN_ANA_B14_1` | Produzione e valore aggiunto per branca di attività - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14` |
| `730_1048_DF_DCCN_ANA_B14_2` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14783218` |
| `730_1048_DF_DCCN_ANA_B14_3` | Imposte e contributi alla produzione per branca di attività - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14916976` |
| `730_1048_DF_DCCN_ANA_B14_4` | Investimenti fissi lordi per tipo di investimento e branca proprietaria - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14218384` |
| `730_1048_DF_DCCN_ANA_B14_5` | Stock di capitale e ammortamenti per tipo di investimento e branca proprietaria - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14110661` |
| `730_1048_DF_DCCN_ANA_B14_6` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 3 cifre) e durata - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14630749` |
| `730_1048_DF_DCCN_ANA_B14_7` | Valori pro capite - edizioni ottobre 2014 - aprile 2019 | `DCCN_ANA_B14990346` |
| `730_1049_DF_DCCN_OCCNSEC2010_B14_1` | Occupati, unità di lavoro, posizioni lavorative e ore lavorate - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCNSEC2010_B14592112` |
| `730_1049_DF_DCCN_OCCNSEC2010_B14_2` | Tassi di irregolarità - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCNSEC2010_B14944675` |
| `730_1049_DF_DCCN_OCCNSEC2010_B14_3` | Popolazione media annua - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCNSEC2010_B1455593` |
| `732_1051_DF_DCCN_SQCQ_B14_1` | Conto economico delle risorse e degli impieghi - edizioni ottobre 2014 - agosto 2019 | `DCCN_SQCQ_B14` |
| `732_1051_DF_DCCN_SQCQ_B14_2` | Contributi alla crescita del PIL - edizioni dicembre 2014 - agosto 2019 | `DCCN_SQCQ_B14` |
| `732_1051_DF_DCCN_SQCQ_B14_3` | Prodotto interno lordo e variazioni (stima preliminare) - edizioni maggio 2016 - luglio 2019 | `DCCN_SQCQ_B14` |
| `732_1052_DF_DCCN_PILQ_B14_1` | Prodotto interno lordo e principali componenti - edizioni ottobre 2014 - agosto 2019 | `DCCN_PILQ_B14` |
| `732_1053_DF_DCCN_QNA_B14_1` | Valore aggiunto per branca di attività - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14804675` |
| `732_1053_DF_DCCN_QNA_B14_2` | Investimenti fissi lordi per tipo di investimento - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14340024` |
| `732_1053_DF_DCCN_QNA_B14_3` | Spesa per i consumi finali delle famiglie - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14165045` |
| `732_1053_DF_DCCN_QNA_B14_4` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2 cifre) e durata - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14340007` |
| `732_1053_DF_DCCN_QNA_B14_5` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni ottobre 2014 - agosto 2019 | `DCCN_QNA_B14` |
| `732_1053_DF_DCCN_QNA_B14_6` | Costi e margini per branca di attività - edizioni dicembre 2014 - agosto 2019 | `DCCN_QNA_B14194707` |
| `732_1054_DF_DCCN_OCCQSEC2010_B14_1` | Occupazione per branca di attività - edizioni ottobre 2014 - agosto 2019 | `DCCN_OCCQSEC2010_B14583549` |
| `733_1055_DF_DCCN_ISTITUZ_ANA_B14_1` | Sequenza dei conti - edizioni ottobre 2015 - aprile 2019 | `DCCN_ISTITUZ_ANA_B14` |
| `733_1055_DF_DCCN_ISTITUZ_ANA_B14_2` | Indicatori su famiglie consumatrici e società non finanziarie - edizioni ottobre 2015 - aprile 2019 | `DCCN_ISTITUZ_ANA_B14965124` |
| `733_1055_DF_DCCN_ISTITUZ_ANA_B14_3` | Stock di attività non finanziarie - edizioni marzo 2015 - dicembre 2018 | `DCCN_ISTITUZ_ANA_B14` |
| `733_1056_DF_DCCN_OCCSISEC2010_B14_1` | Occupazione per branca di attività - edizioni ottobre 2014 - aprile 2019 | `DCCN_OCCSISEC2010_B14244663` |
| `733_1056_DF_DCCN_OCCSISEC2010_B14_2` | Occupazione per sottosettore - edizioni ottobre 2015 - aprile 2019 | `DCCN_OCCSISEC2010_B14445755` |
| `734_1059_DF_DCCN_FPQ_B14_1` | Conto economico - edizioni gennaio 2016 - giugno 2019 | `DCCN_FPQ_B14` |
| `734_1059_DF_DCCN_FPQ_B14_2` | Indicatori (in rapporto al PIL) - edizioni gennaio 2016 - giugno 2019 | `DCCN_FPQ_B14` |
| `734_1060_DF_DCCN_FPA_B14_1` | Conto economico per sottosettore - edizioni ottobre 2015 - aprile 2019 | `DCCN_FPA_B14838214` |
| `734_1060_DF_DCCN_FPA_B14_2` | Indicatori (in rapporto al PIL) - edizioni maggio 2016 - aprile 2019 | `DCCN_FPA_B14` |
| `734_1060_DF_DCCN_FPA_B14_3` | Redditi e retribuzione pro capite per sottosettore - edizioni aprile 2017 - aprile 2019 | `DCCN_FPA_B14551742` |
| `734_1060_DF_DCCN_FPA_B14_4` | Investimenti fissi lordi per sottosettore - edizioni maggio 2016 - aprile 2019 | `DCCN_FPA_B14739452` |
| `734_1060_DF_DCCN_FPA_B14_5` | Imposte e contributi sociali per sottosettore - edizioni aprile 2017 - aprile 2019 | `DCCN_FPA_B1452500` |
| `734_1060_DF_DCCN_FPA_B14_6` | Formazione della spesa per consumi finali - edizioni aprile 2017 - aprile 2019 | `DCCN_FPA_B1459774` |
| `734_1061_DF_DCCN_OTEPPA_B14_1` | Spesa per consumi per funzione (COFOG 2 e 3 cifre) - edizioni dicembre 2015 - aprile 2019 | `DCCN_OTEPPA_B1485257` |
| `734_1061_DF_DCCN_OTEPPA_B14_2` | Voci di uscita per funzione (COFOG 2 e 3 cifre) - edizioni dicembre 2015 - dicembre 2018 | `DCCN_OTEPPA_B1496536` |
| `737_1082_DF_DCCN_SQCT_B14_1` | Sequenza dei conti - edizioni ottobre 2014 - dicembre 2018 | `DCCN_SQCT_B14` |
| `737_1083_DF_DCCN_PILT_B14_1` | Prodotto interno lordo lato produzione - edizioni ottobre 2014 - dicembre 2018 | `DCCN_PILT_B14` |
| `737_1084_DF_DCCN_TNA_B14_1` | Valore aggiunto per branca di attività - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14482776` |
| `737_1084_DF_DCCN_TNA_B14_2` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14819260` |
| `737_1084_DF_DCCN_TNA_B14_3` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2 cifre) e durata - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14956177` |
| `737_1084_DF_DCCN_TNA_B14_4` | Spesa per consumi finali della Pa per funzione di spesa - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14540306` |
| `737_1084_DF_DCCN_TNA_B14_5` | Investimenti fissi lordi per branca proprietaria - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14109142` |
| `737_1084_DF_DCCN_TNA_B14_6` | Valori pro capite - edizioni ottobre 2014 - dicembre 2018 | `DCCN_TNA_B14917547` |
| `737_1087_DF_DCCN_OCCTSEC2010_B14_1` | Occupazione regionale - edizioni ottobre 2014 - dicembre 2018 | `DCCN_OCCTSEC2010_B14950959` |
| `737_1087_DF_DCCN_OCCTSEC2010_B14_2` | Occupazione provinciale - edizioni ottobre 2014 - dicembre 2018 | `DCCN_OCCTSEC2010_B14` |
| `737_1087_DF_DCCN_OCCTSEC2010_B14_3` | Tasso di irregolarità - edizioni ottobre 2014 - dicembre 2018 | `DCCN_OCCTSEC2010_B14680790` |
| `737_1087_DF_DCCN_OCCTSEC2010_B14_4` | Popolazione media annua - edizioni ottobre 2014 - dicembre 2018 | `DCCN_OCCTSEC2010_B14451627` |
| `737_1093_DF_DCCN_ISTITUZ_TNA_B14_1` | Reddito disponibile delle famiglie nelle regioni italiane - edizioni novembre 2015 - dicembre 2018 | `DCCN_ISTITUZ_TNA_B14726141` |
| `750_1117_DF_DCCN_VAAGSIPET_B14_1` | Produzione e valore aggiunto ai prezzi base - edizioni giugno 2015 - maggio 2019 | `DCCN_VAAGSIPET_B14478480` |
| `750_1117_DF_DCCN_VAAGSIPET_B14_2` | Prodotti e voci di costo - edizioni giugno 2015 - maggio 2019 | `DCCN_VAAGSIPET_B14` |
| `760_1140_DF_DCCN_SHA_B14_1` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e finanziamento - edizioni giugno 2018 e giugno 2019 | `DCCN_SHA_B1476072` |
| `760_1140_DF_DCCN_SHA_B14_2` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e soggetto erogatore - edizioni giugno 2018 e giugno 2019 | `DCCN_SHA_B14338694` |
| `760_1140_DF_DCCN_SHA_B14_3` | Spesa sanitaria per soggetto erogatore e tipo di finanziamento - edizioni giugno 2018 e giugno 2019 | `DCCN_SHA_B14825941` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_1` | Indicatori di produttività - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `96_1068_DF_DCCN_PROTSOC_B14_1` | Conti economici consolidati - edizioni maggio 2015 e aprile 2019 | `DCCN_PROTSOC_B14330145` |
| `96_1068_DF_DCCN_PROTSOC_B14_2` | Prestazioni secondo evento, rischio e bisogno - edizioni maggio 2015 e aprile 2019 | `DCCN_PROTSOC_B14` |
| `98_1066_DF_DCCN_PRODUTTIVITA_B14_1` | Indicatori di produttività - edizioni marzo 2015 - marzo 2019 | `DCCN_PRODUTTIVITA_B14803649` |
| `98_1066_DF_DCCN_PRODUTTIVITA_B14_2` | Contributi alla crescita del valore aggiunto - edizioni marzo 2015 - marzo 2019 | `DCCN_PRODUTTIVITA_B14972708` |
| `98_1066_DF_DCCN_PRODUTTIVITA_B14_3` | Contributi alla crescita della produttività del lavoro - edizioni marzo 2015 - marzo 2019 | `DCCN_PRODUTTIVITA_B14314547` |
| `98_1066_DF_DCCN_PRODUTTIVITA_B14_4` | Serie per il calcolo delle produttività - edizioni marzo 2015 - marzo 2019 | `DCCN_PRODUTTIVITA_B14473313` |
| `98_1066_DF_DCCN_PRODUTTIVITA_B14_5` | Contributi settoriali alla variazione della produttività del lavoro - edizioni marzo 2015 - marzo 2019 | `DCCN_PRODUTTIVITA_B14104430` |
| `DF_BULK_HVD` | HVD | `VIRTUALDSD` |
| `SDDS_PLUS_CPI_DF_167_744_1` | Prezzi al consumo | `DCSP_NIC1B2025` |
| `SDDS_PLUS_NAG_08_DF_163_156_1` | Conti nazionali - prezzi correnti | `DCCN_SQCQ` |
| `SDDS_PLUS_NAG_08_DF_163_156_2` | Conti nazionali - valori concatenati | `DCCN_SQCQ` |
| `SDDS_PLUS_POP_DF_22_315_1` | Popolazione | `DCIS_POPORESBIL1` |

#### Conti non finanziari trimestrali per settore istituzionale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `162_1064_DF_DCCN_ISTITUZ_QNA1_1` | Sequenza dei conti | `DCCN_ISTITUZ_QNA1` |
| `162_1064_DF_DCCN_ISTITUZ_QNA1_2` | Indicatori su famiglie e società non finanziarie | `DCCN_ISTITUZ_QNA1` |
| `162_1064_DF_DCCN_ISTITUZ_QNA1_3` | Aggregati destagionalizzati | `DCCN_ISTITUZ_QNA1` |

#### Conti e aggregati economici nazionali trimestrali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `163_1226_DF_DCCN_QNA1_1` | Valore aggiunto per branca di attività | `DCCN_QNA1` |
| `163_1226_DF_DCCN_QNA1_2` | Investimenti fissi lordi per tipo di investimento | `DCCN_QNA1` |
| `163_1226_DF_DCCN_QNA1_3` | Spesa per i consumi finali delle famiglie | `DCCN_QNA1` |
| `163_1226_DF_DCCN_QNA1_4` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2018 2 cifre) e durata | `DCCN_QNA1` |
| `163_1226_DF_DCCN_QNA1_5` | Redditi da lavoro dipendente e componenti per branca di attività | `DCCN_QNA1` |
| `163_1226_DF_DCCN_QNA1_6` | Costi e margini per branca di attività | `DCCN_QNA1` |
| `163_156_DF_DCCN_SQCQ_1` | Conto economico delle risorse e degli impieghi | `DCCN_SQCQ` |
| `163_156_DF_DCCN_SQCQ_2` | Contributi alla crescita del PIL | `DCCN_SQCQ` |
| `163_156_DF_DCCN_SQCQ_3` | Prodotto interno lordo e variazioni (stima preliminare) | `DCCN_SQCQ` |
| `163_184_DF_DCCN_PILQ_1` | Prodotto interno lordo e principali componenti | `DCCN_PILQ` |
| `163_88_DF_DCCN_OCCQSEC2010_1` | Occupazione per branca di attività | `DCCN_OCCQSEC2010` |
| `163_88_DF_DCCN_OCCQSEC2010_2` | Popolazione media del periodo | `DCCN_OCCQSEC2010` |

#### Conti nazionali - versione 2019

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `163_24_DF_DCCN_QNA_1` | Valore aggiunto per branca di attività - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `163_24_DF_DCCN_QNA_2` | Investimenti fissi lordi per tipo di investimento - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `163_24_DF_DCCN_QNA_3` | Spesa per i consumi finali delle famiglie - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `163_24_DF_DCCN_QNA_4` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2 cifre) e durata - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `163_24_DF_DCCN_QNA_5` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA762968` |
| `163_24_DF_DCCN_QNA_6` | Costi e margini per branca di attività - edizioni ottobre 2019 - settembre 2024 | `DCCN_QNA` |
| `19_366_DF_DCCN_PROTSOC_B19_1` | Conti economici consolidati - edizioni ottobre 2019 - aprile 2024 | `DCCN_PROTSOC_B19` |
| `19_366_DF_DCCN_PROTSOC_B19_2` | Prestazioni secondo evento, rischio e bisogno - edizioni ottobre 2019 - aprile 2024 | `DCCN_PROTSOC_B19` |
| `1_1064_DF_DCCN_ISTITUZ_QNA1_B19_1` | Sequenza dei conti - edizioni ottobre 2019 - luglio 2024 | `DCCN_ISTITUZ_QNA1_B19` |
| `1_1064_DF_DCCN_ISTITUZ_QNA1_B19_2` | Indicatori su famiglie e società non finanziarie - edizioni ottobre 2019 - luglio 2024 | `DCCN_ISTITUZ_QNA1_B19` |
| `1_1064_DF_DCCN_ISTITUZ_QNA1_B19_3` | Aggregati destagionalizzati - edizioni ottobre 2019 - luglio 2024 | `DCCN_ISTITUZ_QNA1_B19` |
| `1_184_DF_DCCN_PILQ_B19_1` | Prodotto interno lordo e principali componenti - edizioni ottobre 2019 - settembre 2024 | `DCCN_PILQ_B19` |
| `1_88_DF_DCCN_OCCQSEC2010_B19_1` | Occupazione per branca di attività - edizioni ottobre 2019 - settembre 2024 | `DCCN_OCCQSEC2010_B19` |
| `1_88_DF_DCCN_OCCQSEC2010_B19_2` | Popolazione media del periodo - edizioni ottobre 2019 - settembre 2024 | `DCCN_OCCQSEC2010_B19` |
| `1_963_DF_DCCN_SHA_B19_1` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e finanziamento - edizioni giugno 2020 - maggio 2024 | `DCCN_SHA_B19` |
| `1_963_DF_DCCN_SHA_B19_2` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e soggetto erogatore - edizioni giugno 2020 - maggio 2024 | `DCCN_SHA_B19` |
| `1_963_DF_DCCN_SHA_B19_3` | Spesa sanitaria per soggetto erogatore e tipo di finanziamento - edizioni giugno 2020 - maggio 2024 | `DCCN_SHA_B19` |
| `2_505_DF_DCCN_SQCN_B19_1` | Sequenza dei conti - edizioni settembre 2019 - marzo 2024 | `DCCN_SQCN_B19` |
| `2_506_DF_DCCN_PILN_B19_1` | Prodotto interno lordo e principali componenti - edizioni settembre 2019 - marzo 2024 | `DCCN_PILN_B19` |
| `2_507_DF_DCCN_OCCNSEC2010_B19_1` | Occupati, unità di lavoro, posizioni lavorative e ore lavorate - edizioni settembre 2019 - marzo 2024 | `DCCN_OCCNSEC2010_B19` |
| `2_507_DF_DCCN_OCCNSEC2010_B19_2` | Tassi di irregolarità - edizioni settembre 2019 - marzo 2024 | `DCCN_OCCNSEC2010_B19` |
| `2_507_DF_DCCN_OCCNSEC2010_B19_3` | Popolazione media annua - edizioni settembre 2019 - marzo 2024 | `DCCN_OCCNSEC2010_B19` |
| `3_156_DF_DCCN_SQCQ_B19_1` | Conto economico delle risorse e degli impieghi - edizioni ottobre 2019 - settembre 2024 | `DCCN_SQCQ_B19` |
| `3_156_DF_DCCN_SQCQ_B19_2` | Contributi alla crescita del PIL - edizioni ottobre 2019 - settembre 2024 | `DCCN_SQCQ_B19` |
| `3_156_DF_DCCN_SQCQ_B19_3` | Prodotto interno lordo e variazioni (stima preliminare) - edizioni ottobre 2019 - settembre 2024 | `DCCN_SQCQ_B19` |
| `3_48_DF_DCCN_VAAGSIPET_B19_1` | Produzione e valore aggiunto ai prezzi base - edizioni maggio 2020 - giugno 2024 | `DCCN_VAAGSIPET_B19` |
| `3_48_DF_DCCN_VAAGSIPET_B19_2` | Prodotti e voci di costo - edizioni maggio 2020 - giugno 2024 | `DCCN_VAAGSIPET_B19` |
| `4_1063_DF_DCCN_ISTITUZ_ANA1_B19_1` | Sequenza dei conti - edizioni ottobre 2019 - aprile 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_1063_DF_DCCN_ISTITUZ_ANA1_B19_2` | Indicatori su famiglie consumatrici e società non finanziarie - edizioni ottobre 2019 - aprile 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_1063_DF_DCCN_ISTITUZ_ANA1_B19_3` | Valore aggiunto e redditi da lavoro dipendente per branca di attività economica - edizioni ottobre 2019 - aprile 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_1063_DF_DCCN_ISTITUZ_ANA1_B19_4` | Investimenti fissi lordi per tipo di investimento - edizioni ottobre 2019 - aprile 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_1063_DF_DCCN_ISTITUZ_ANA1_B19_5` | Stock di attività non finanziarie - edizioni luglio 2021 - gennaio 2024 | `DCCN_ISTITUZ_ANA1_B19` |
| `4_805_DF_DCCN_OCCSISEC2010_B19_1` | Occupazione per branca di attività - edizioni ottobre 2019 - aprile 2024 | `DCCN_OCCSISEC2010_B19` |
| `4_805_DF_DCCN_OCCSISEC2010_B19_2` | Occupazione per sottosettore - edizioni ottobre 2019 - aprile 2024 | `DCCN_OCCSISEC2010_B19` |
| `5_42_DF_DCCN_FPQ_B19_1` | Conto economico - edizioni ottobre 2019 - luglio 2024 | `DCCN_FPQ_B19` |
| `5_42_DF_DCCN_FPQ_B19_2` | Indicatori (in rapporto al PIL) - edizioni ottobre 2019 - luglio 2024 | `DCCN_FPQ_B19` |
| `5_815_DF_DCCN_FPA_B19_1` | Conto economico per sottosettore - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_815_DF_DCCN_FPA_B19_2` | Indicatori (in rapporto al PIL) - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_815_DF_DCCN_FPA_B19_3` | Redditi e retribuzione pro capite per sottosettore -edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_815_DF_DCCN_FPA_B19_4` | Investimenti fissi lordi per sottosettore - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_815_DF_DCCN_FPA_B19_5` | Imposte e contributi sociali per sottosettore - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_815_DF_DCCN_FPA_B19_6` | Formazione della spesa per consumi finali - edizioni ottobre 2019 - aprile 2024 | `DCCN_FPA_B19` |
| `5_94_DF_DCCN_OTEPPA_B19_1` | Spesa per consumi per funzione (COFOG 2 e 3 cifre) - edizioni ottobre 2019 - aprile 2024 | `DCCN_OTEPPA_B19` |
| `5_94_DF_DCCN_OTEPPA_B19_2` | Voci di uscita per funzione (COFOG 2 e 3 cifre) - edizioni febbraio 2020 - dicembre 2023 | `DCCN_OTEPPA_B19` |
| `6_1095_DF_DCCN_ISTITUZ_TNA1_B19_1` | Reddito disponibile delle famiglie nelle regioni italiane - edizioni gennaio 2020 - dicembre 2023 | `DCCN_ISTITUZ_TNA1_B19` |
| `6_379_DF_DCCN_OCCTSEC2010_B19_1` | Occupazione regionale - edizioni gennaio 2020 - dicembre 2023 | `DCCN_OCCTSEC2010_B19` |
| `6_379_DF_DCCN_OCCTSEC2010_B19_2` | Occupazione provinciale - edizioni gennaio 2020 - dicembre 2023 | `DCCN_OCCTSEC2010_B19` |
| `6_379_DF_DCCN_OCCTSEC2010_B19_3` | Tasso di irregolarità - edizioni gennaio 2020 - dicembre 2023 | `DCCN_OCCTSEC2010_B19` |
| `6_379_DF_DCCN_OCCTSEC2010_B19_4` | Popolazione media annua - edizioni gennaio 2020 - dicembre 2023 | `DCCN_OCCTSEC2010_B19` |
| `6_382_DF_DCCN_SQCT_B19_1` | Sequenza dei conti - edizioni gennaio 2020 - dicembre 2023 | `DCCN_SQCT_B19` |
| `6_498_DF_DCCN_PILT_B19_1` | Prodotto interno lordo lato produzione - edizioni gennaio 2020 - dicembre 2023 | `DCCN_PILT_B19` |
| `7_1027_DF_DCCN_PEFA_B19_1` | Risorse e impieghi: schema di sintesi - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_2` | Risorse per attività e tipo di flusso - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_3` | Impieghi per attività e tipo di flusso - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_4` | Impieghi rilevanti per le emissioni atmosferiche (impieghi da combustione) - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_5` | Vettori di indicatori chiave sui flussi di energia - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_6` | Tavola di raccordo: consumo di energia - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_7` | Impieghi dei flussi di energia per tipo di uso - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_8` | Intensità energetica - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1027_DF_DCCN_PEFA_B19_9` | Intensità di emissione dei consumi energetici - edizioni dicembre 2019 - dicembre 2023 | `DCCN_PEFA_B19` |
| `7_1028_DF_DCCN_EGSS_B19_1` | Produzione, valore aggiunto, esportazioni - edizioni febbraio 2020 - dicembre 2023 | `DCCN_EGSS_B19` |
| `7_1028_DF_DCCN_EGSS_B19_2` | Occupazione (unità di lavoro) - edizioni febbraio 2020 - dicembre 2023 | `DCCN_EGSS_B19` |
| `7_187_DF_DCCN_CONTIEMATMREV2_B19_1` | Attività produttive - edizioni novembre 2019 - dicembre 2023 | `DCCN_CONTIEMATMREV2_B19` |
| `7_187_DF_DCCN_CONTIEMATMREV2_B19_2` | Famiglie - edizioni novembre 2019 - dicembre 2023 | `DCCN_CONTIEMATMREV2_B19` |
| `7_187_DF_DCCN_CONTIEMATMREV2_B19_3` | Raccordo tra totale NAMEA e totale UNFCCC/CLRTAP - edizioni novembre 2019 - dicembre 2023 | `DCCN_CONTIEMATMREV2_B19` |
| `7_187_DF_DCCN_CONTIEMATMREV2_B19_4` | Intensità della produzione e del valore aggiunto - edizioni novembre 2019 - dicembre 2023 | `DCCN_CONTIEMATMREV2_B19` |
| `7_187_DF_DCCN_CONTIEMATMREV2_B19_5` | Intensità della occupazione - edizioni novembre 2019 - dicembre 2023 | `DCCN_CONTIEMATMREV2_B19` |
| `7_26_DF_DCCN_IMPAMB1_B19_1` | Categoria di imposta - edizioni ottobre 2019 - aprile 2024 | `DCCN_IMPAMB1_B19` |
| `7_26_DF_DCCN_IMPAMB1_B19_2` | Unità che corrisponde l'imposta - edizioni ottobre 2019 - aprile 2024 | `DCCN_IMPAMB1_B19` |
| `7_26_DF_DCCN_IMPAMB1_B19_3` | Gettito corrisposto dalle attività economiche - edizioni ottobre 2019 - aprile 2024 | `DCCN_IMPAMB1_B19` |
| `7_26_DF_DCCN_IMPAMB1_B19_4` | Classe CEPA - edizioni ottobre 2019 - aprile 2024 | `DCCN_IMPAMB1_B19` |
| `7_26_DF_DCCN_IMPAMB1_B19_5` | Destinazione del gettito - edizioni ottobre 2019 - aprile 2024 | `DCCN_IMPAMB1_B19` |
| `7_334_DF_DCCN_FLUMAT_B19_1` | Indicatori aggregati nazionali - edizioni febbraio 2020 - giugno 2024 | `DCCN_FLUMAT_B19` |
| `7_334_DF_DCCN_FLUMAT_B19_2` | Estrazione interna di materiali utilizzati - edizioni febbraio 2020 - giugno 2024 | `DCCN_FLUMAT_B19` |
| `7_334_DF_DCCN_FLUMAT_B19_3` | Scambi con il resto del mondo - edizioni febbraio 2020 - giugno 2024 | `DCCN_FLUMAT_B19` |
| `7_334_DF_DCCN_FLUMAT_B19_4` | Indicatori aggregati regionali - edizioni febbraio 2022 - giugno 2024 | `DCCN_FLUMAT_B19` |
| `7_953_DF_DCCN_SPESAPROTAMB_B19_1` | Spesa nazionale - edizioni febbraio 2020 - febbraio 2024 | `DCCN_SPESAPROTAMB_B19` |
| `7_953_DF_DCCN_SPESAPROTAMB_B19_2` | Aggregati economici per settore istituzionale - edizioni febbraio 2020 - febbraio 2024 | `DCCN_SPESAPROTAMB_B19` |
| `7_953_DF_DCCN_SPESAPROTAMB_B19_3` | Investimenti e produzione ausiliaria delle società come produttori ausiliari per attività economica - edizioni febbraio 2020 - febbraio 2024 | `DCCN_SPESAPROTAMB_B19` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_1` | Indicatori di produttività - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_2` | Contributi alla crescita del valore aggiunto - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_3` | Contributi alla crescita della produttività del lavoro - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_4` | Serie per il calcolo delle produttività - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `8_197_DF_DCCN_PRODUTTIVITA_B19_5` | Contributi settoriali alla variazione della produttività del lavoro - edizioni novembre 2019 - aprile 2024 | `DCCN_PRODUTTIVITA_B19` |
| `92_504_DF_DCCN_ANA_1` | Produzione e valore aggiunto per branca di attività - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_2` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_3` | Imposte e contributi alla produzione per branca di attività - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_4` | Investimenti fissi lordi per tipo di investimento e branca proprietaria - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_5` | Stock di capitale e ammortamenti per tipo di investimento e branca proprietaria | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_6` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 3 cifre) e durata - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `92_504_DF_DCCN_ANA_7` | Valori pro capite - edizioni settembre 2019 - marzo 2024 | `DCCN_ANA` |
| `93_500_DF_DCCN_TNA_1` | Valore aggiunto per branca di attività - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `93_500_DF_DCCN_TNA_2` | Redditi da lavoro dipendente e componenti per branca di attività - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `93_500_DF_DCCN_TNA_3` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2 cifre) e durata - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `93_500_DF_DCCN_TNA_4` | Spesa per consumi finali della Pa per funzione di spesa - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `93_500_DF_DCCN_TNA_5` | Investimenti fissi lordi per branca proprietaria - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `93_500_DF_DCCN_TNA_6` | Valori pro capite - edizioni gennaio 2020 - dicembre 2023 | `DCCN_TNA` |
| `DF_BULK_DCCN_FPA` | Raccordo tra fabbisogno del settore pubblico ed indebitamento netto delle amministrazioni pubbliche | `VIRTUALDSD` |

#### Conti ambientali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `71_1028_DF_DCCN_EGSS1_1` | Produzione, valore aggiunto, esportazioni | `DCCN_EGSS1` |
| `71_1028_DF_DCCN_EGSS1_2` | Investimenti per la mitigazione dei cambiamenti climatici | `DCCN_EGSS1` |
| `71_1028_DF_DCCN_EGSS1_3` | Occupazione (unità di lavoro) | `DCCN_EGSS1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_1` | Spesa nazionale | `DCCN_SPESAPROTAMB1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_2` | Aggregati economici per settore istituzionale | `DCCN_SPESAPROTAMB1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_3` | Investimenti e produzione ausiliaria delle società come produttori ausiliari per attività economica | `DCCN_SPESAPROTAMB1` |
| `72_1028_DF_DCCN_ESST_1` | Contributi e altri trasferimenti a fini ambientali - per settore istituzionale erogante e ricevente e per finalità ambientale | `DCCN_ESST` |
| `72_1028_DF_DCCN_ESST_2` | Contributi e altri trasferimenti a fini ambientali erogati da Amministrazioni pubbliche a Società - per attività economica e finalità ambientale | `DCCN_ESST` |
| `97_1027_DF_DCCN_PEFA_1` | Risorse e impieghi: schema di sintesi | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_2` | Risorse per attività e tipo di flusso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_3` | Impieghi per attività e tipo di flusso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_4` | Impieghi rilevanti per le emissioni atmosferiche (impieghi da combustione) | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_5B` | Vettori di indicatori chiave sui flussi di energia | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_6` | Tavola di raccordo: consumo di energia | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_7` | Impieghi dei flussi di energia per tipo di uso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_8` | Intensità energetica | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_9` | Intensità di emissione dei consumi energetici | `DCCN_PEFA` |
| `97_1028_DF_DCCN_EGSS_1` | Produzione, valore aggiunto, esportazioni | `DCCN_EGSS` |
| `97_1028_DF_DCCN_EGSS_2` | Occupazione (unità di lavoro) | `DCCN_EGSS` |
| `97_187_DF_DCCN_CONTIEMATMREV2_1` | Attività produttive | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_2` | Famiglie | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_3` | Raccordo tra totale NAMEA e totale UNFCCC/CLRTAP | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_4` | Intensità della produzione e del valore aggiunto | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_5` | Intensità della occupazione | `DCCN_CONTIEMATMREV2` |
| `97_26_DF_DCCN_IMPAMB1_1` | Categoria di imposta | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_2` | Unità che corrisponde l'imposta | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_3` | Gettito corrisposto dalle attività economiche | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_4` | Classe CEPA | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_5` | Destinazione del gettito | `DCCN_IMPAMB1` |
| `97_334_DF_DCCN_FLUMAT_1` | Indicatori aggregati nazionali | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_2` | Estrazione interna di materiali utilizzati | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_3` | Scambi con il resto del mondo | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_4` | Indicatori aggregati regionali | `DCCN_FLUMAT` |
| `97_953_DF_DCCN_SPESAPROTAMB_1` | Spesa nazionale | `DCCN_SPESAPROTAMB` |
| `97_953_DF_DCCN_SPESAPROTAMB_2` | Aggregati economici per settore istituzionale | `DCCN_SPESAPROTAMB` |
| `97_953_DF_DCCN_SPESAPROTAMB_3` | Investimenti, consumi intermedi e produzione ausiliaria delle società come produttori ausiliari per attività economica | `DCCN_SPESAPROTAMB` |

#### Sistema dei conti della sanità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `91_963_DF_DCCN_SHA_1` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e finanziamento | `DCCN_SHA` |
| `91_963_DF_DCCN_SHA_2` | Spesa sanitaria per tipo di funzione di assistenza sanitaria e soggetto erogatore | `DCCN_SHA` |
| `91_963_DF_DCCN_SHA_3` | Spesa sanitaria per soggetto erogatore e tipo di finanziamento | `DCCN_SHA` |

#### Conti e aggregati economici nazionali annuali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `92_1225_DF_DCCN_ANA1_1` | Produzione e valore aggiunto per branca di attività | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_2` | Redditi da lavoro dipendente e componenti per branca di attività | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_3` | Imposte e contributi alla produzione per branca di attività | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_4` | Investimenti fissi lordi per tipo di investimento e branca proprietaria | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_5` | Stock di capitale e ammortamenti per tipo di investimento e branca proprietaria | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_6` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2018 3 cifre) e durata | `DCCN_ANA1` |
| `92_1225_DF_DCCN_ANA1_7` | Valori pro capite | `DCCN_ANA1` |
| `92_505_DF_DCCN_SQCN_1` | Sequenza dei conti | `DCCN_SQCN` |
| `92_506_DF_DCCN_PILN_1` | Prodotto interno lordo e principali componenti | `DCCN_PILN` |
| `92_507_DF_DCCN_OCCNSEC2010_1` | Occupati, unità di lavoro, posizioni lavorative e ore lavorate | `DCCN_OCCNSEC2010` |
| `92_507_DF_DCCN_OCCNSEC2010_2` | Tassi di irregolarità | `DCCN_OCCNSEC2010` |
| `92_507_DF_DCCN_OCCNSEC2010_3` | Popolazione media annua | `DCCN_OCCNSEC2010` |
| `999_1226_DF_DCCN_NOE_1` | Valore aggiunto generato dall'economia non osservata per componente e branca di attività | `DCCN_NOE` |

#### Conti e aggregati economici territoriali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `93_1095_DF_DCCN_ISTITUZ_TNA1_1` | Reddito disponibile delle famiglie nelle regioni italiane | `DCCN_ISTITUZ_TNA1` |
| `93_1227` | Principali aggregati territoriali di Contabilità Nazionale | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_1` | Valore aggiunto per branca di attività | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_2` | Redditi da lavoro dipendente e componenti per branca di attività | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_3` | Spesa per consumi finali delle famiglie per voce di spesa (Coicop 2018 2 cifre) e durata | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_4` | Spesa per consumi finali della Pa per funzione di spesa | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_5` | Investimenti fissi lordi per branca proprietaria | `DCCN_TNA1` |
| `93_1227_DF_DCCN_TNA1_6` | Valori pro capite | `DCCN_TNA1` |
| `93_379_DF_DCCN_OCCTSEC2010_1` | Occupazione regionale | `DCCN_OCCTSEC2010` |
| `93_379_DF_DCCN_OCCTSEC2010_2` | Occupazione provinciale | `DCCN_OCCTSEC2010` |
| `93_379_DF_DCCN_OCCTSEC2010_3` | Tasso di irregolarità | `DCCN_OCCTSEC2010` |
| `93_379_DF_DCCN_OCCTSEC2010_4` | Popolazione media annua | `DCCN_OCCTSEC2010` |
| `93_382_DF_DCCN_SQCT_1` | Sequenza dei conti | `DCCN_SQCT` |
| `93_498_DF_DCCN_PILT_1` | Prodotto interno lordo lato produzione | `DCCN_PILT` |

#### Conti della branca agricoltura, silvicoltura e pesca

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `93_48_DF_DCCN_VAAGSIPET_1` | Produzione e valore aggiunto ai prezzi base | `DCCN_VAAGSIPET` |
| `93_48_DF_DCCN_VAAGSIPET_2` | Prodotti e voci di costo | `DCCN_VAAGSIPET` |

#### Conti non finanziari annuali per settore istituzionale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `94_1063_DF_DCCN_ISTITUZ_ANA1_1` | Sequenza dei conti | `DCCN_ISTITUZ_ANA1` |
| `94_1063_DF_DCCN_ISTITUZ_ANA1_2` | Indicatori su famiglie consumatrici e società non finanziarie | `DCCN_ISTITUZ_ANA1` |
| `94_1063_DF_DCCN_ISTITUZ_ANA1_3` | Valore aggiunto e redditi da lavoro dipendente per branca di attività economica | `DCCN_ISTITUZ_ANA1` |
| `94_1063_DF_DCCN_ISTITUZ_ANA1_4` | Investimenti fissi lordi per tipo di investimento | `DCCN_ISTITUZ_ANA1` |
| `94_1063_DF_DCCN_ISTITUZ_ANA1_5` | Stock di attività non finanziarie | `DCCN_ISTITUZ_ANA1` |
| `94_805_DF_DCCN_OCCSISEC2010_1` | Occupazione per branca di attività | `DCCN_OCCSISEC2010` |

#### Conti e aggregati economici delle Pubbliche Amministrazioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `94_805_DF_DCCN_OCCSISEC2010_2` | Occupazione per sottosettore | `DCCN_OCCSISEC2010` |
| `95_42_DF_DCCN_FPQ_1` | Conto economico | `DCCN_FPQ` |
| `95_42_DF_DCCN_FPQ_2` | Indicatori (in rapporto al PIL) | `DCCN_FPQ` |
| `95_815_DF_DCCN_FPA_1` | Conto economico per sottosettore | `DCCN_FPA` |
| `95_815_DF_DCCN_FPA_2` | Indicatori (in rapporto al PIL) | `DCCN_FPA` |
| `95_815_DF_DCCN_FPA_3` | Redditi e retribuzione pro capite per sottosettore | `DCCN_FPA` |
| `95_815_DF_DCCN_FPA_4` | Investimenti fissi lordi per sottosettore | `DCCN_FPA` |
| `95_815_DF_DCCN_FPA_5` | Imposte e contributi sociali per sottosettore | `DCCN_FPA` |
| `95_815_DF_DCCN_FPA_6` | Formazione della spesa per consumi finali | `DCCN_FPA` |
| `95_94_DF_DCCN_OTEPPA_1` | Spesa per consumi per funzione (COFOG 2 e 3 cifre) | `DCCN_OTEPPA` |
| `95_94_DF_DCCN_OTEPPA_2` | Voci di uscita per funzione (COFOG 2 e 3 cifre) | `DCCN_OTEPPA` |
| `DF_BULK_DCCN_FPA` | Raccordo tra fabbisogno del settore pubblico ed indebitamento netto delle amministrazioni pubbliche | `VIRTUALDSD` |

#### Conti della Protezione sociale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `97_366_DF_DCCN_PROTSOC_1` | Conti economici consolidati | `DCCN_PROTSOC` |
| `97_366_DF_DCCN_PROTSOC_2` | Prestazioni secondo evento, rischio e bisogno | `DCCN_PROTSOC` |

#### Misure di produttività

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `98_197_DF_DCCN_PRODUTTIVITA_1` | Indicatori di produttività | `DCCN_PRODUTTIVITA` |
| `98_197_DF_DCCN_PRODUTTIVITA_2` | Contributi alla crescita del valore aggiunto | `DCCN_PRODUTTIVITA` |
| `98_197_DF_DCCN_PRODUTTIVITA_3` | Contributi alla crescita della produttività del lavoro | `DCCN_PRODUTTIVITA` |
| `98_197_DF_DCCN_PRODUTTIVITA_4` | Serie per il calcolo delle produttività | `DCCN_PRODUTTIVITA` |
| `98_197_DF_DCCN_PRODUTTIVITA_5` | Contributi settoriali alla variazione della produttività del lavoro | `DCCN_PRODUTTIVITA` |

### Salute e sanità (`Z0810HEA`): 231 dataflow

#### Cause di morte

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `39_1005_DF_DCIS_SUICIDI_1` | Suicidi - popolazione di 15 anni e oltre - Principali dati | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_2` | Sesso ed età | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_3` | Malattie associate | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_4` | Modalità del suicidio | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_5` | Modalità del suicidio e malattie associate | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_6` | Istruzione | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_7` | Stato civile | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_8` | Mese del decesso | `DCIS_SUICIDI` |
| `39_1005_DF_DCIS_SUICIDI_9` | Cittadinanza | `DCIS_SUICIDI` |
| `39_1_DF_DCIS_IND_MORT_EDU_1` | Indicatori di mortalità per causa e titolo di studio | `DCIS_IND_MORT_EDU` |
| `39_493_DF_DCIS_CMORTE1_EV_1` | Causa - prov. | `DCIS_CMORTE1_EV` |
| `39_493_DF_DCIS_CMORTE1_EV_2` | Causa ed età | `DCIS_CMORTE1_EV` |
| `39_493_DF_DCIS_CMORTE1_EV_3` | Causa e paese di cittadinanza | `DCIS_CMORTE1_EV` |
| `39_493_DF_DCIS_CMORTE1_EV_4` | Età e paese di cittadinanza | `DCIS_CMORTE1_EV` |
| `39_493_DF_DCIS_CMORTE1_EV_5` | Istruzione, stato civile e mese di decesso | `DCIS_CMORTE1_EV` |
| `39_493_DF_DCIS_CMORTE1_EV_6` | Anno di nascita | `DCIS_CMORTE1_EV` |
| `39_494_DF_DCIS_CMORTE1_RES_1` | Causa - prov. | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_2` | Causa ed età | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_3` | Causa e paese di cittadinanza | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_4` | Età e paese di cittadinanza | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_5` | Istruzione, stato civile e mese di decesso | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_6` | Anno di nascita | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_7` | Anno di matrimonio ed età del coniuge | `DCIS_CMORTE1_RES` |
| `39_494_DF_DCIS_CMORTE1_RES_8` | Quozienti di mortalità - prov. | `DCIS_CMORTE1_RES` |
| `39_57_DF_DCIS_CMORTEM_1` | Rapporto tra causa iniziale e causa multipla di morte | `DCIS_CMORTEM` |
| `39_57_DF_DCIS_CMORTEM_2` | Numero di patologie per causa iniziale di morte | `DCIS_CMORTEM` |
| `39_57_DF_DCIS_CMORTEM_3` | Numero di menzioni per causa multipla di morte | `DCIS_CMORTEM` |
| `39_57_DF_DCIS_CMORTEM_4` | Mortalità infantile - rapporto tra causa iniziale e causa multipla | `DCIS_CMORTEM` |
| `39_57_DF_DCIS_CMORTEM_5` | Mortalità infantile - numero di menzioni per causa multipla di morte | `DCIS_CMORTEM` |
| `39_700_DF_DCIS_CMORTEINF2_EV_1` | Causa ed età | `DCIS_CMORTEINF2_EV` |
| `39_700_DF_DCIS_CMORTEINF2_EV_2` | Causa e cittadinanza della madre | `DCIS_CMORTEINF2_EV` |
| `39_700_DF_DCIS_CMORTEINF2_EV_3` | Età, istruzione ed età della madre, filiazione e mese di decesso - prov. | `DCIS_CMORTEINF2_EV` |
| `39_700_DF_DCIS_CMORTEINF2_EV_4` | Cittadinanza della madre - prov. | `DCIS_CMORTEINF2_EV` |
| `39_701_DF_DCIS_CMORTEINF2_RES_1` | Causa | `DCIS_CMORTEINF2_RES` |
| `39_701_DF_DCIS_CMORTEINF2_RES_2` | Età, istruzione ed età della madre, filiazione e mese di decesso - prov. | `DCIS_CMORTEINF2_RES` |
| `39_701_DF_DCIS_CMORTEINF2_RES_3` | Cittadinanza della madre - prov. | `DCIS_CMORTEINF2_RES` |
| `39_701_DF_DCIS_CMORTEINF2_RES_4` | Quozienti di mortalità infantile - prov. | `DCIS_CMORTEINF2_RES` |
| `DF_BULK_CAUSESOFDE` | Cause di morte - Short_list V2024-01-30 | `VIRTUALDSD` |
| `DF_BULK_NOTASULTAS` | Nota sul tasso standardizzato di mortalità | `VIRTUALDSD` |
| `DF_BULK_SUICIDESAN` | Suicidi e tentativi di suicidio serie interrotte 1985-2008 | `VIRTUALDSD` |
| `DF_BULK_SUICIDI` | Suicidi e malattie associate - metadati | `VIRTUALDSD` |

#### Servizi sanitari e loro ricorso

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_1` | Medici di medicina generale e pediatri libera scelta per sesso e classi di età - regione | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_2` | Professionisti attivi (inclusi medici specializzandi) per sesso, classe di età e professioni sanitarie - regione | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_3` | Professionisti attivi (esclusi medici specializzandi) per sesso, settore di lavoro e professioni sanitarie - regione | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_4` | Professionisti attivi (esclusi medici specializzandi) con rapporto di lavoro dipendente per settore di lavoro, carattere occupazione e professioni sanitarie - ripartizioni | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_5` | Professionisti attivi (esclusi medici specializzandi e farmacisti) per codice Ateco "Assistenza sanitaria (86)" e settore di lavoro - ripartizione | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_6` | Farmacisti attivi per settore di lavoro e codice Ateco prevalente - ripartizione | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_7` | Medici specialisti attivi per sesso, età e specializzazione medica prevalente esercitata | `DCIS_HEALTH_CARE_WORKF` |
| `3_973_DF_DCIS_HEALTH_CARE_WORKF_8` | Medici specialisti attivi per area e prime quattro specialità per numerosità - regione | `DCIS_HEALTH_CARE_WORKF` |
| `43_236_DF_DCIS_ASSBASE_1` | Strutture sanitarie per l'assistenza di base - serie interrotte | `DCIS_ASSBASE` |
| `43_237_DF_DCIS_STRSANDISTR_1` | Tipologia delle strutture sanitarie distrettuali | `DCIS_STRSANDISTR` |
| `43_237_DF_DCIS_STRSANDISTR_2` | Attività delle strutture sanitarie distrettuali | `DCIS_STRSANDISTR` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_1` | Sesso ed età | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_2` | Sesso e stato civile | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_3` | Aggregati clinici | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_4` | Dimissioni per ricoveri in day hospital | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_5` | Degenza media in ricovero ordinario | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_6` | Pazienti ricoverati in luogo diverso da quello di residenza - reg. | `DCIS_OSPDISTPSICHRES` |
| `43_283_DF_DCIS_OSPDISTPSICHRES_7` | Pazienti ricoverati in luogo diverso da quello di residenza - prov. | `DCIS_OSPDISTPSICHRES` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_1` | Istituti di cura | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_2` | Dimissioni per tipo di istituto | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_3` | Dimissioni per regime e tipo di ricovero | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_4` | Dimissioni per aggregato clinico | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_5` | Dimissioni per tipo di reparto | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_6` | Dimissioni di pazienti in trattamento sanitaro obbligatorio (TSO) | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_7` | Pazienti ricoverati in luogo diverso da quello di residenza - reg. | `DCIS_OSPDISTPSICHRIC` |
| `43_284_DF_DCIS_OSPDISTPSICHRIC_8` | Pazienti ricoverati in luogo diverso da quello di residenza - prov. | `DCIS_OSPDISTPSICHRIC` |
| `43_339_DF_DCIS_OSPSTRA_1` | Sesso, età e cittadinanza del paziente | `DCIS_OSPSTRA` |
| `43_339_DF_DCIS_OSPSTRA_2` | Diagnosi principale | `DCIS_OSPSTRA` |
| `43_339_DF_DCIS_OSPSTRA_3` | Provincia di dimissione | `DCIS_OSPSTRA` |
| `43_495_DF_DCIS_OSPEDSSN_1` | Struttura e attività degli istituti di cura del SSN | `DCIS_OSPEDSSN` |
| `43_495_DF_DCIS_OSPEDSSN_2` | Struttura e attività degli istituti di cura del SSN per area di specializzazione | `DCIS_OSPEDSSN` |
| `43_495_DF_DCIS_OSPEDSSN_3` | Apparecchiature biomedicali negli istituti di cura del SSN | `DCIS_OSPEDSSN` |
| `43_495_DF_DCIS_OSPEDSSN_4` | Personale degli istituti di cura del SSN | `DCIS_OSPEDSSN` |
| `43_967_DF_DCIS_OSPED_1` | Istituti pubblici e privati e loro attività | `DCIS_OSPED` |
| `43_967_DF_DCIS_OSPED_2` | Posti letto e attività per specializzazione clinica | `DCIS_OSPED` |
| `43_973_DF_DCIS_PERS_SANIT_1` | Personale sanitario - serie interrotte | `DCIS_PERS_SANIT` |
| `43_98_DF_DCIS_RSERVSAN_1` | Visite mediche | `DCIS_RSERVSAN` |
| `43_98_DF_DCIS_RSERVSAN_2` | Visite mediche - valori standardizzati e regionali | `DCIS_RSERVSAN` |
| `43_98_DF_DCIS_RSERVSAN_3` | Accertamenti diagnostici | `DCIS_RSERVSAN` |
| `43_98_DF_DCIS_RSERVSAN_4` | Accertamenti diagnostici - valori standardizzati e regionali | `DCIS_RSERVSAN` |
| `43_994_DF_DCIS_OSPED_COM_1` | Istituti pubblici e privati | `DCIS_OSPED_COM` |
| `43_994_DF_DCIS_OSPED_COM_2` | Posti letto per specializzazione clinica | `DCIS_OSPED_COM` |
| `83_63_DF_DCCV_AVQ_PERSONE_213` | Ricorso al pronto soccorso e alla guardia medica - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_214` | Ricorso al pronto soccorso e alla guardia medica - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_215` | Ricorso al pronto soccorso e alla guardia medica - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_216` | Ricorso al pronto soccorso e alla guardia medica - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_217` | Ricoveri ospedalieri - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_218` | Ricoveri ospedalieri - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_219` | Ricoveri ospedalieri - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_220` | Ricoveri ospedalieri - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_221` | Soddisfazione per i vari aspetti del ricovero - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_222` | Soddisfazione per i vari aspetti del ricovero - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_223` | Soddisfazione per i vari aspetti del ricovero - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_256` | Soddisfazione per i vari aspetti del ricovero - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Incidenti stradali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `41_269_DF_DCIS_INCIDENTISTR1_1` | Incidenti stradali con lesioni alle persone | `DCIS_INCIDENTISTR1` |
| `41_270_DF_DCIS_MORTIFERITISTR1_1` | Morti e feriti in incidenti stradali | `DCIS_MORTIFERITISTR1` |
| `41_270_DF_DCIS_MORTIFERITISTR1_1_1` | dataflow eliminato | `DCIS_MORTIFERITISTR1` |
| `41_270_DF_DCIS_MORTIFERITISTR1_TS1_1` | Morti e feriti in incidenti stradali - Anni 2001, 2002, 2003 | `DCIS_MORTIFERITISTR1` |
| `41_270_DF_DCIS_MORTIFERITISTR1_TS2_1` | Morti e feriti in incidenti stradali - Anni 2004, 2005, 2006 | `DCIS_MORTIFERITISTR1` |
| `41_270_DF_DCIS_MORTIFERITISTR1_TS3_1` | Morti e feriti in incidenti stradali - Anni 2007, 2008, 2009 | `DCIS_MORTIFERITISTR1` |
| `41_271_DF_DCIS_VEICOLIINCID1_1` | Veicoli coinvolti in incidenti stradali | `DCIS_VEICOLIINCID1` |
| `41_287_DF_DCIS_INDINCIDENT_1` | Indice di mortalità | `DCIS_INDINCIDENT` |
| `41_287_DF_DCIS_INDINCIDENT_2` | Indice di lesività | `DCIS_INDINCIDENT` |
| `41_288_DF_DCIS_VEICOLIPRA_1` | Veicoli - Pubblico registro automobilistico | `DCIS_VEICOLIPRA` |
| `41_983_DF_DCIS_INCIDMORFER_COM_1` | Incidenti, morti e feriti - comuni | `DCIS_INCIDMORFER_COM` |
| `41_993_DCIS_VEICOLIPRA_COM_1` | Veicoli - Pubblico registro automobilistico - comuni | `DCIS_VEICOLIPRA_COM` |

#### Salute riproduttiva della donna

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `42_1108_DF_DCIS_IVG_CARATTEV1_1` | Tipo di intervento, terapia antalgica e settimane di amenorrea | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_10` | Luogo di aborto - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_11` | Tipo di complicazione - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_12` | Presenza di malformazioni fetali - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_2` | Tipo di intervento, terapia antalgica ed età gestazionale | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_3` | Tipo di intervento - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_4` | Terapia antalgica - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_5` | Settimane di amenorrea - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_6` | Età gestazionale - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_7` | Istituzione che ha rilasciato la certificazione - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_8` | Giorni di attesa tra certificazione e intervento - prov. | `DCIS_IVG_CARATTEV1` |
| `42_1108_DF_DCIS_IVG_CARATTEV1_9` | Livello di urgenza - prov. | `DCIS_IVG_CARATTEV1` |
| `42_210_DF_DCIS_IVG_MIGRAZIONE_1` | Indicatori di emigrazione | `DCIS_IVG_MIGRAZIONE` |
| `42_210_DF_DCIS_IVG_MIGRAZIONE_2` | Indicatori di immigrazione | `DCIS_IVG_MIGRAZIONE` |
| `42_210_DF_DCIS_IVG_MIGRAZIONE_3` | Eventi per regione di residenza della donna e regione di intervento | `DCIS_IVG_MIGRAZIONE` |
| `42_320_DF_DCIS_ABORTISPONTN_1` | Aborti spontanei - dimissioni rispetto al luogo di nascita della donna | `DCIS_ABORTISPONTN` |
| `42_324_DF_DCIS_ABORTISPONTR_1` | Età e settimane di amenorrea | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_10` | Stato civile - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_11` | Titolo di studio - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_12` | Condizione professionale - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_13` | Storia riproduttiva della donna e numerosità dell'evento - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_14` | Utilizzo di tecniche di procreazione medicalmente assistita - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_15` | Metodo di procreazione medicalmente assistita - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_16` | Numero medio settimane di amenorrea - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_17` | Età media della donna - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_2` | Età, stato civile e titolo di studio | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_3` | Età e condizione professionale | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_4` | Età, storia riproduttiva della donna e numerosità dell'evento | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_5` | Numero medio di settimane di amenorrea | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_6` | Tassi e rapporti | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_7` | Tassi e rapporti standardizzati, tasso di abortività spontanea totale | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_8` | Età - prov. | `DCIS_ABORTISPONTR` |
| `42_324_DF_DCIS_ABORTISPONTR_9` | Settimane di amenorrea - prov. | `DCIS_ABORTISPONTR` |
| `42_325_DF_DCIS_ABORTISPONTL_1` | Età e paese di cittadinanza della donna | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_10` | Paese di cittadinanza della donna - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_11` | Tipo di intervento - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_12` | Terapia antalgica - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_13` | Tipo di complicazione - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_14` | Utilizzo di tecniche di procreazione medicalmente assistita - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_15` | Metodo di procreazione medicalmente assistita - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_16` | Luogo di aborto - prov. | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_2` | Età della donna e settimana di amenorrea | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_3` | Età della donna e utilizzo di tecniche di procreazione medicalmente assistita | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_4` | Età della donna e metodo di procreazione medicalmente assistita | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_5` | Tipo di intervento, di complicazione e settimana di amenorrea | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_6` | Degenza media per tipo intervento e settimane di amenorrea | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_7` | Regione di residenza della donna | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_8` | Degenza media e tipo di complicazione | `DCIS_ABORTISPONTL` |
| `42_325_DF_DCIS_ABORTISPONTL_9` | Età della donna - prov. | `DCIS_ABORTISPONTL` |
| `42_70_DF_DCIS_IVG_CARATTDON_1` | Età, stato civile e storia riproduttiva | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_10` | Età - prov. di nascita | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_11` | Età - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_12` | Minorenni per assenso - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_13` | Età delle donne con cittadinanza straniera - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_14` | Paese di cittadinanza - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_15` | Stato civile - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_16` | Titolo di studio - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_17` | Condizione professionale - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_18` | Storia riproduttiva - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_2` | Dettaglio età e storia riproduttiva | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_3` | Età, stato civile e titolo di studio | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_4` | Età, stato civile e condizione proessionale | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_5` | Tasso di abortività volontaria (per 1000 donne) totale e stadardizzato | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_6` | Tasso di abortività volontaria per età e stato civile (per 1000 donne) | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_7` | Tasso di abortività volontaria delle donne minorenni (per 1000 donne) | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_8` | Età media all'interruzione volontaria di gravidanza - prov. di residenza | `DCIS_IVG_CARATTDON` |
| `42_70_DF_DCIS_IVG_CARATTDON_9` | Età - prov. di evento | `DCIS_IVG_CARATTDON` |

#### Stili di vita e fattori di rischio

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_201` | Abitudine al fumo - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_202` | Abitudine al fumo - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_203` | Abitudine al fumo - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_204` | Abitudine al fumo - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_85_DF_DCCV_AVQ_PERSONE1_211` | Acqua e bevande gassate - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_212` | Acqua e bevande gassate - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_213` | Acqua e bevande gassate - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_214` | Acqua e bevande gassate - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_215` | Vino e birra - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_216` | Vino e birra - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_217` | Vino e birra - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_218` | Vino e birra - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_219` | Aperitivi, amari e liquori - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_220` | Aperitivi, amari e liquori - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_221` | Aperitivi, amari e liquori - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_222` | Aperitivi, amari e liquori - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_223` | Alcolici fuori pasto - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_224` | Alcolici fuori pasto - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_225` | Alcolici fuori pasto - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_226` | Alcolici fuori pasto - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_227` | Indice di massa corporea e controllo del peso - sesso | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_228` | Indice di massa corporea - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_229` | Indice di massa corporea - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_230` | Indice di massa corporea - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_231` | Indice di massa corporea - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_232` | Incidenti in ambiente domestico - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_233` | Incidenti in ambiente domestico - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_234` | Incidenti in ambiente domestico - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_235` | Incidenti in ambiente domestico - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_236` | Abitudini nei pasti - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_237` | Abitudini nei pasti - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_238` | Abitudini nei pasti - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_239` | Abitudini nei pasti - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_240` | Salumi, carni, uova, pesce - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_241` | Salumi, carni, uova, pesce - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_242` | Salumi, carni, uova, pesce - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_243` | Salumi, carni, uova, pesce - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_244` | Pane, legumi, dolci, latte e formaggi - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_245` | Pane, legumi, dolci, latte e formaggi - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_246` | Pane, legumi, dolci, latte e formaggi - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_247` | Pane, legumi, dolci, latte e formaggi - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_248` | Verdure, ortaggi e frutta - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_249` | Verdure, ortaggi e frutta - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_250` | Verdure, ortaggi e frutta - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_251` | Verdure, ortaggi e frutta - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_252` | Olio e sale - età dettaglio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_253` | Olio e sale - età, titolo di studio | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_254` | Olio e sale - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_255` | Olio e sale - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |

#### Stato di salute e consumo di farmaci

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_205` | Stato di salute- età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_206` | Stato di salute - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_207` | Stato di salute- posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_208` | Stato di salute - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_209` | Consumo di farmaci - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_210` | Consumo di farmaci - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_211` | Consumo di farmaci - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_212` | Consumo di farmaci - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

### Condizioni economiche delle famiglie e disuguaglianze (`HOU`): 217 dataflow

#### Reddito delle persone fisiche (Irpef) - comuni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `30_1008_DF_MEF_REDDITIIRPEF_COM_1` | Contribuenti e principali categorie di reddito | `MEF_REDDITIIRPEF_COM` |
| `30_1008_DF_MEF_REDDITIIRPEF_COM_2` | Contribuenti e reddito complessivo per classi di importo | `MEF_REDDITIIRPEF_COM` |

#### Fiducia dei consumatori

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `30_264_DF_DCSC_FIDCONS_1` | Climi grezzi (base 2021=100) - Climi grezzi e destagionalizzati (base 2010=100) - livello nazionale e ripartizionale | `DCSC_FIDCONS` |
| `30_264_DF_DCSC_FIDCONS_10` | Climi grezzi e destagionalizzati - livello nazionale e ripartizionale (base 2010=100) | `DCSC_FIDCONS746631` |
| `30_264_DF_DCSC_FIDCONS_11` | Saldi mensili grezzi e destagionalizzati - livello nazionale e ripartizionale | `DCSC_FIDCONS525585` |
| `30_264_DF_DCSC_FIDCONS_12` | Saldi mensili grezzi per classi di età | `DCSC_FIDCONS518554` |
| `30_264_DF_DCSC_FIDCONS_13` | Saldi mensili grezzi per sesso | `DCSC_FIDCONS196102` |
| `30_264_DF_DCSC_FIDCONS_14` | Saldi mensili grezzi per livello di istruzione | `DCSC_FIDCONS905230` |
| `30_264_DF_DCSC_FIDCONS_15` | Saldi mensili grezzi per condizione professionale | `DCSC_FIDCONS92036` |
| `30_264_DF_DCSC_FIDCONS_16` | Domande mensili grezze - livello nazionale | `DCSC_FIDCONS659484` |
| `30_264_DF_DCSC_FIDCONS_17` | Previsioni di spesa - saldi e domande trimestrali grezzi da gennaio 2006 - livello nazionale | `DCSC_FIDCONS525176` |
| `30_264_DF_DCSC_FIDCONS_18` | Previsioni di spesa - saldi e domande mensili grezzi fino a dicembre 2005 - livello nazionale | `DCSC_FIDCONS769824` |
| `30_264_DF_DCSC_FIDCONS_2` | Saldi mensili grezzi - livello nazionale e ripartizionale | `DCSC_FIDCONS` |
| `30_264_DF_DCSC_FIDCONS_3` | Saldi mensili grezzi per classi di età | `DCSC_FIDCONS376881` |
| `30_264_DF_DCSC_FIDCONS_4` | Saldi mensili grezzi per sesso | `DCSC_FIDCONS293784` |
| `30_264_DF_DCSC_FIDCONS_5` | Saldi mensili grezzi per livello di istruzione | `DCSC_FIDCONS293221` |
| `30_264_DF_DCSC_FIDCONS_6` | Saldi mensili grezzi per condizione professionale | `DCSC_FIDCONS409060` |
| `30_264_DF_DCSC_FIDCONS_7` | Domande mensili grezze - livello nazionale | `DCSC_FIDCONS862744` |
| `30_264_DF_DCSC_FIDCONS_8` | Previsioni di spesa - saldi e domande trimestrali grezzi da gennaio 2006 - livello nazionale | `DCSC_FIDCONS415780` |
| `30_264_DF_DCSC_FIDCONS_9` | Previsioni di spesa - saldi e domande mensili grezzi da gen 1998 fino a dic 2005 - livello nazionale | `DCSC_FIDCONS533896` |

#### Spese per consumi delle famiglie

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `31_124_DF_DCCV_SPEMMFAM_1` | Tipo di Spesa | `DCCV_SPEMMFAM` |
| `31_124_DF_DCCV_SPEMMFAM_2` | Ampiezza della famiglia | `DCCV_SPEMMFAM` |
| `31_124_DF_DCCV_SPEMMFAM_3` | Tipologia familiare | `DCCV_SPEMMFAM` |
| `31_124_DF_DCCV_SPEMMFAM_4` | Condizione professionale della persona di riferimento | `DCCV_SPEMMFAM` |
| `31_124_DF_DCCV_SPEMMFAM_5` | Regioni | `DCCV_SPEMMFAM` |
| `31_163_DF_DCCV_FAMCOMPORT_1` | Cambiamenti nelle abitudini di spesa | `DCCV_FAMCOMPORT` |
| `31_199_DF_DCCV_INDCONSUMI_1` | Regioni | `DCCV_INDCONSUMI` |
| `31_199_DF_DCCV_INDCONSUMI_2` | Ampiezza della famiglia | `DCCV_INDCONSUMI` |
| `31_199_DF_DCCV_INDCONSUMI_3` | Tipologia familiare | `DCCV_INDCONSUMI` |
| `31_199_DF_DCCV_INDCONSUMI_4` | Condizione professionale della persona di riferimento | `DCCV_INDCONSUMI` |
| `31_206_DF_DCCV_SPQUINTO_1` | Regioni | `DCCV_SPQUINTO` |
| `31_206_DF_DCCV_SPQUINTO_2` | Ampiezza della famiglia | `DCCV_SPQUINTO` |
| `31_206_DF_DCCV_SPQUINTO_3` | Tipologia familiare | `DCCV_SPQUINTO` |
| `31_206_DF_DCCV_SPQUINTO_4` | Condizione professionale della persona di riferimento | `DCCV_SPQUINTO` |
| `31_213_DF_DCCV_SPEFFCOMP_1` | Famiglie e tipo di consumi | `DCCV_SPEFFCOMP` |
| `31_214_DF_DCCV_SPEFFDETT_1` | Spesa media mensile e tipologia di acquisti | `DCCV_SPEFFDETT` |
| `31_739_DF_DCCV_SPEMEFAM_1` | Cambiamenti nelle abitudini di spesa (2018-2021) | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_10` | Condizione professionale della persona di riferimento | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_11` | Regioni e tipo di comune | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_2` | Cambiamenti nelle abitudini di spesa (2014-2017) | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_3` | Ampiezza della famiglia | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_4` | Tipologia familiare | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_5` | Titolo di studio della persona di riferimento | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_6` | Condizione professionale della persona di riferimento | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_7` | Quantili di spesa | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_8` | Voce di spesa (ECoicop) | `DCCV_SPEMEFAM` |
| `31_739_DF_DCCV_SPEMEFAM_9` | Ampiezza e tipologia familiare | `DCCV_SPEMEFAM` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_1` | Cambiamenti nelle abitudini di spesa (dal 2018) | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_10` | Condizione professionale della persona di riferimento | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_11` | Regioni e tipo di comune | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_2` | Cambiamenti nelle abitudini di spesa (2014-2017) | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_3` | Ampiezza della famiglia | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_4` | Tipologia familiare | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_5` | Titolo di studio della persona di riferimento | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_6` | Condizione professionale della persona di riferimento | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_7` | Quantili di spesa | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_8` | Voce di spesa (Coicop 2018) | `DCCV_SPEMEFAM_COICOP_2018` |
| `31_740_DF_DCCV_SPEMEFAM_COICOP_2018_9` | Ampiezza e tipologia familiare | `DCCV_SPEMEFAM_COICOP_2018` |

#### Reddito familiare

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `32_221_DF_DCCV_GINIREDD_1` | Indice di Gini regionale | `DCCV_GINIREDD` |
| `32_223_DF_DCCV_FONTEPRED_1` | Ampiezza della famiglia | `DCCV_FONTEPRED` |
| `32_223_DF_DCCV_FONTEPRED_2` | Tipologia familiare | `DCCV_FONTEPRED` |
| `32_223_DF_DCCV_FONTEPRED_3` | Minori e anziani in famiglia | `DCCV_FONTEPRED` |
| `32_223_DF_DCCV_FONTEPRED_4` | Sesso ed età del principale percettore | `DCCV_FONTEPRED` |
| `32_223_DF_DCCV_FONTEPRED_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_FONTEPRED` |
| `32_223_DF_DCCV_FONTEPRED_6` | Regioni e tipo di comune | `DCCV_FONTEPRED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_1` | Ampiezza della famiglia | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_2` | Tipologia familiare | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_3` | Minori in famiglia | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_4` | Anziani in famiglia | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_5` | Sesso del principale percettore | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_6` | Classe di età del principale percettore | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_7` | Titolo di studio del principale percettore | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_8` | Condizione professionale del principale percettore | `DCCV_REDNETFAMFONTERED` |
| `32_292_DF_DCCV_REDNETFAMFONTERED_9` | Regioni e tipo di comune | `DCCV_REDNETFAMFONTERED` |
| `32_38_DF_DCCV_QUINTOREDD_1` | Ampiezza della famiglia | `DCCV_QUINTOREDD` |
| `32_38_DF_DCCV_QUINTOREDD_2` | Tipologia familiare | `DCCV_QUINTOREDD` |
| `32_38_DF_DCCV_QUINTOREDD_3` | Minori e anziani in famiglia | `DCCV_QUINTOREDD` |
| `32_38_DF_DCCV_QUINTOREDD_4` | Sesso e età del principale percettore | `DCCV_QUINTOREDD` |
| `32_38_DF_DCCV_QUINTOREDD_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_QUINTOREDD` |
| `32_38_DF_DCCV_QUINTOREDD_6` | Regioni | `DCCV_QUINTOREDD` |
| `DF_BULK_DCCV_INCOME_GINI` | Nota sul reddito familiare e sull'indice di Gini | `VIRTUALDSD` |

#### Condizioni abitative

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `33_179_DF_DCCV_ABITAFFOLL_1` | Ampiezza della famiglia e tipologia familiare | `DCCV_ABITAFFOLL885162` |
| `33_179_DF_DCCV_ABITAFFOLL_2` | Minori e anziani in famiglia | `DCCV_ABITAFFOLL` |
| `33_179_DF_DCCV_ABITAFFOLL_3` | Sesso e età del principale percettore | `DCCV_ABITAFFOLL` |
| `33_179_DF_DCCV_ABITAFFOLL_4` | Titolo di studio e condizione professionale del principale percettore | `DCCV_ABITAFFOLL692462` |
| `33_179_DF_DCCV_ABITAFFOLL_5` | Livello del reddito e abitazione in affitto o di proprietà | `DCCV_ABITAFFOLL927630` |
| `33_179_DF_DCCV_ABITAFFOLL_6` | Regioni e tipo di comune | `DCCV_ABITAFFOLL95029` |
| `33_225_DF_DCCV_ABITSPESA_1` | Abitazione in affitto o di proprietà | `DCCV_ABITSPESA28941` |
| `33_225_DF_DCCV_ABITSPESA_2` | Ampiezza della famiglia e tipologia familiare | `DCCV_ABITSPESA766788` |
| `33_225_DF_DCCV_ABITSPESA_3` | Minori e anziani in famiglia | `DCCV_ABITSPESA65092` |
| `33_225_DF_DCCV_ABITSPESA_4` | Sesso e età del principale percettore | `DCCV_ABITSPESA10280` |
| `33_225_DF_DCCV_ABITSPESA_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_ABITSPESA167769` |
| `33_225_DF_DCCV_ABITSPESA_6` | Regioni e tipo di comune | `DCCV_ABITSPESA765677` |
| `33_290_DF_DCCV_TITGODABIT_1` | Ampiezza della famiglia e tipologia familiare | `DCCV_TITGODABIT569443` |
| `33_290_DF_DCCV_TITGODABIT_2` | Minori e anziani in famiglia | `DCCV_TITGODABIT782980` |
| `33_290_DF_DCCV_TITGODABIT_3` | Sesso e età del principale percettore | `DCCV_TITGODABIT424707` |
| `33_290_DF_DCCV_TITGODABIT_4` | Titolo di studio e condizione professionale del principale percettore | `DCCV_TITGODABIT441142` |
| `33_290_DF_DCCV_TITGODABIT_5` | Livello di reddito (Quinto di reddito equivalente) | `DCCV_TITGODABIT167045` |
| `33_290_DF_DCCV_TITGODABIT_6` | Regioni e tipo di comune | `DCCV_TITGODABIT879079` |
| `33_350_DF_DCCV_ABITSPESA_STRA_1` | Spesa per l'abitazione delle famiglie con componenti stranieri | `DCCV_ABITSPESA_STRA` |
| `33_4_DF_DCCV_ABITPROBL_1` | Ampiezza della famiglia e tipologia familiare | `DCCV_ABITPROBL921767` |
| `33_4_DF_DCCV_ABITPROBL_2` | Minori e anziani in famiglia | `DCCV_ABITPROBL992593` |
| `33_4_DF_DCCV_ABITPROBL_3` | Sesso e età del principale percettore | `DCCV_ABITPROBL937987` |
| `33_4_DF_DCCV_ABITPROBL_4` | Titolo di studio e condizione professionale del principale percettore | `DCCV_ABITPROBL781115` |
| `33_4_DF_DCCV_ABITPROBL_5` | Livello del reddito e abitazione in affitto o di proprietà | `DCCV_ABITPROBL465442` |
| `33_4_DF_DCCV_ABITPROBL_6` | Regioni e tipo di comune | `DCCV_ABITPROBL695623` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_16` | Spazi esterni e riscaldamento nell'abitazione | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_17` | Modalità di fornitura del gas | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_18` | Cambio dell'abitazione | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_19` | Spese, acqua e altri problemi dell'abitazione | `DCCV_AVQ_FAMIGLIE` |

#### Povertà

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `34_178_DF_DCCV_INCPOVAFAM_1` | Dati per numero di componenti | `DCCV_INCPOVAFAM645469` |
| `34_178_DF_DCCV_INCPOVAFAM_2` | Dati per tipologia familiare | `DCCV_INCPOVAFAM105930` |
| `34_178_DF_DCCV_INCPOVAFAM_3` | Dati per famiglia con figli minori | `DCCV_INCPOVAFAM44146` |
| `34_178_DF_DCCV_INCPOVAFAM_4` | Dati per famiglia con anziani | `DCCV_INCPOVAFAM596092` |
| `34_178_DF_DCCV_INCPOVAFAM_5` | Dati per età della persona di riferimento | `DCCV_INCPOVAFAM924025` |
| `34_178_DF_DCCV_INCPOVAFAM_6` | Dati per titolo di studio della persona di riferimento | `DCCV_INCPOVAFAM222931` |
| `34_178_DF_DCCV_INCPOVAFAM_7` | Dati per occupazione della persona di riferimento | `DCCV_INCPOVAFAM701613` |
| `34_198_DF_DCCV_INCPOVRFAM_1` | Dati nazionali e sub nazionali | `DCCV_INCPOVRFAM658002` |
| `34_198_DF_DCCV_INCPOVRFAM_2` | Dati per numero di componenti | `DCCV_INCPOVRFAM550198` |
| `34_198_DF_DCCV_INCPOVRFAM_3` | Dati per tipologia familiare | `DCCV_INCPOVRFAM884778` |
| `34_198_DF_DCCV_INCPOVRFAM_4` | Dati per famiglia con figli minori | `DCCV_INCPOVRFAM67514` |
| `34_198_DF_DCCV_INCPOVRFAM_5` | Dati per famiglia con anziani | `DCCV_INCPOVRFAM310011` |
| `34_198_DF_DCCV_INCPOVRFAM_6` | Dati per età della persona di riferimento | `DCCV_INCPOVRFAM324161` |
| `34_198_DF_DCCV_INCPOVRFAM_7` | Dati per titolo di studio della persona di riferimento | `DCCV_INCPOVRFAM323819` |
| `34_198_DF_DCCV_INCPOVRFAM_8` | Dati per occupazione della persona di riferimento | `DCCV_INCPOVRFAM449447` |
| `34_201_DF_DCCV_INDPOVASS_1` | Indicatori di povertà assoluta | `DCCV_INDPOVASS` |
| `34_202_DF_DCCV_INDPOVREL_1` | Indicatori di povertà relativa | `DCCV_INDPOVREL` |
| `34_204_DF_DCCV_INTPOVAFAM_1` | Intensità di povertà assoluta familiare | `DCCV_INTPOVAFAM787989` |
| `34_205_DF_DCCV_INTPOVRFAM_1` | Intensità di povertà relativa familiare | `DCCV_INTPOVRFAM414428` |
| `34_211_DF_DCCV_SOGLIAPOVA_1` | Soglia di povertà assoluta | `DCCV_SOGLIAPOVA` |
| `34_211_DF_DCCV_SOGLIAPOVA_2` | Soglia di povertà assoluta | `DCCV_SOGLIAPOVA` |
| `34_212_DF_DCCV_SOGLIAPOVR_1` | Soglia di povertà relativa | `DCCV_SOGLIAPOVR` |
| `34_727_DF_DCCV_POVERTA_1` | Principali indicatori | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_10` | Individui poveri - regione di residenza | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_11` | Linee e soglie di povertà relativa | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_2` | Famiglie povere - ampiezza della famiglia | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_3` | Famiglie povere - tipologia familiare | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_4` | Famiglie povere - età della persona di riferimento | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_5` | Famiglie povere - condizione professionale della persona di riferimento | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_6` | Famiglie povere - titolo di studio della persona di riferimento | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_7` | Famiglie povere - tipo comune di residenza | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_8` | Famiglie povere - regione di residenza | `DCCV_POVERTA` |
| `34_727_DF_DCCV_POVERTA_9` | Individui poveri - sesso ed età | `DCCV_POVERTA` |
| `34_728_DF_DCCV_POVERTA_BRKN1_1` | Famiglie povere - caratteristiche socio-demografiche | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_2` | Famiglie povere - regione di residenza | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_3` | Famiglie povere - tipo comune di residenza | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_4` | Individui poveri - regione di residenza | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_5` | Individui poveri - sesso ed età | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_6` | Linee e soglie di povertà relativa | `DCCV_POVERTA_BRKN1` |
| `34_728_DF_DCCV_POVERTA_BRKN1_7` | Principali indicatori | `DCCV_POVERTA_BRKN1` |

#### Disagio economico

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `34_215_DF_DCCV_ARRETRATI_1` | Ampiezza della famiglia | `DCCV_ARRETRATI` |
| `34_215_DF_DCCV_ARRETRATI_2` | Tipologia familiare | `DCCV_ARRETRATI` |
| `34_215_DF_DCCV_ARRETRATI_3` | Minori e anziani in famiglia | `DCCV_ARRETRATI` |
| `34_215_DF_DCCV_ARRETRATI_4` | Sesso ed età del principale percettore | `DCCV_ARRETRATI` |
| `34_215_DF_DCCV_ARRETRATI_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_ARRETRATI` |
| `34_215_DF_DCCV_ARRETRATI_6` | Ripartizioni e tipo di comune | `DCCV_ARRETRATI` |
| `34_216_DF_DCCV_IMPREV_1` | Ampiezza della famiglia | `DCCV_IMPREV337725` |
| `34_216_DF_DCCV_IMPREV_2` | Tipologia familiare | `DCCV_IMPREV362099` |
| `34_216_DF_DCCV_IMPREV_3` | Minori e anziani in famiglia | `DCCV_IMPREV867721` |
| `34_216_DF_DCCV_IMPREV_4` | Sesso ed età del principale percettore | `DCCV_IMPREV632246` |
| `34_216_DF_DCCV_IMPREV_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_IMPREV475557` |
| `34_216_DF_DCCV_IMPREV_6` | Ripartizioni, regioni e tipo di comune | `DCCV_IMPREV311267` |
| `34_217_DF_DCCV_CARICOPES_1` | Ampiezza della famiglia | `DCCV_CARICOPES100063` |
| `34_217_DF_DCCV_CARICOPES_2` | Tipologia familiare | `DCCV_CARICOPES394374` |
| `34_217_DF_DCCV_CARICOPES_3` | Minori e anziani in famiglia | `DCCV_CARICOPES908549` |
| `34_217_DF_DCCV_CARICOPES_4` | Sesso ed età del principale percettore | `DCCV_CARICOPES980074` |
| `34_217_DF_DCCV_CARICOPES_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_CARICOPES430739` |
| `34_217_DF_DCCV_CARICOPES_6` | Ripartizioni e tipo di comune | `DCCV_CARICOPES192674` |
| `34_218_DF_DCCV_DIFFBENDUR_1` | Ampiezza della famiglia | `DCCV_DIFFBENDUR888397` |
| `34_218_DF_DCCV_DIFFBENDUR_2` | Tipologia familiare | `DCCV_DIFFBENDUR225191` |
| `34_218_DF_DCCV_DIFFBENDUR_3` | Minori e anziani in famiglia | `DCCV_DIFFBENDUR862535` |
| `34_218_DF_DCCV_DIFFBENDUR_4` | Sesso ed età del principale percettore | `DCCV_DIFFBENDUR253019` |
| `34_218_DF_DCCV_DIFFBENDUR_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_DIFFBENDUR643784` |
| `34_218_DF_DCCV_DIFFBENDUR_6` | Ripartizioni e tipo di comune | `DCCV_DIFFBENDUR439071` |
| `34_219_DF_DCCV_NOSOLDI_1` | Ampiezza della famiglia | `DCCV_NOSOLDI695402` |
| `34_219_DF_DCCV_NOSOLDI_2` | Tipologia familiare | `DCCV_NOSOLDI283245` |
| `34_219_DF_DCCV_NOSOLDI_3` | Minori e anziani in famiglia | `DCCV_NOSOLDI967938` |
| `34_219_DF_DCCV_NOSOLDI_4` | Sesso ed età del principale percettore | `DCCV_NOSOLDI553368` |
| `34_219_DF_DCCV_NOSOLDI_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_NOSOLDI984822` |
| `34_219_DF_DCCV_NOSOLDI_6` | Ripartizioni e tipo di comune | `DCCV_NOSOLDI363305` |
| `34_220_DF_DCCV_REDDFINMES_1` | Ampiezza della famiglia | `DCCV_REDDFINMES572604` |
| `34_220_DF_DCCV_REDDFINMES_2` | Tipologia familiare | `DCCV_REDDFINMES706445` |
| `34_220_DF_DCCV_REDDFINMES_3` | Minori e anziani in famiglia | `DCCV_REDDFINMES807648` |
| `34_220_DF_DCCV_REDDFINMES_4` | Sesso ed età del principale percettore | `DCCV_REDDFINMES723295` |
| `34_220_DF_DCCV_REDDFINMES_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_REDDFINMES147075` |
| `34_220_DF_DCCV_REDDFINMES_6` | Ripartizioni e tipo di comune | `DCCV_REDDFINMES351375` |
| `34_226_DF_PERCEPIT_1` | Ampiezza della famiglia | `PERCEPIT974457` |
| `34_226_DF_PERCEPIT_2` | Tipologia familiare | `PERCEPIT213747` |
| `34_226_DF_PERCEPIT_3` | Minori e anziani in famiglia | `PERCEPIT` |
| `34_226_DF_PERCEPIT_4` | Sesso ed età del principale percettore | `PERCEPIT406502` |
| `34_226_DF_PERCEPIT_5` | Titolo di studio e condizione professionale del principale percettore | `PERCEPIT263604` |
| `34_226_DF_PERCEPIT_6` | Ripartizioni, regioni e tipo di comune | `PERCEPIT8019` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_1` | Ampiezza della famiglia | `DCCV_FAMNOVOCISPESA612944` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_2` | Tipologia familiare | `DCCV_FAMNOVOCISPESA259406` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_3` | Minori e anziani in famiglia | `DCCV_FAMNOVOCISPESA483945` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_4` | Sesso ed età del principale percettore | `DCCV_FAMNOVOCISPESA353191` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_5` | Titolo di studio e condizione professionale del principale percettore | `DCCV_FAMNOVOCISPESA931227` |
| `34_280_DF_DCCV_FAMNOVOCISPESA_6` | Ripartizioni e tipo di comune | `DCCV_FAMNOVOCISPESA823327` |
| `498_1104_DF_DCCV_RISKPOV_1` | Ampiezza della famiglia | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_10` | Tipologia familiare | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_11` | Fonte principale di reddito della famiglia | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_12` | Minori e anziani in famiglia | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_13` | Sesso ed età del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_14` | Titolo di studio e condizione professionale del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_15` | Cittadinanza del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_16` | Ripartizioni e tipo di comune | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_2` | Tipologia familiare | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_3` | Fonte principale di reddito della famiglia | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_4` | Minori e anziani in famiglia | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_5` | Sesso ed età del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_6` | Titolo di studio e condizione professionale del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_7` | Cittadinanza del principale percettore | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_8` | Ripartizioni e tipo di comune | `DCCV_RISKPOV` |
| `498_1104_DF_DCCV_RISKPOV_9` | Ampiezza della famiglia | `DCCV_RISKPOV` |

#### Giudizio sulla situazione economica e possesso di beni durevoli

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `82_87_DF_DCCV_AVQ_FAMIGLIE_13` | Giudizio sulla situazione economica - ampiezza della famiglia | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_14` | Giudizio sulla situazione economica - reg. e tipo di comune | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_15` | Possesso di beni durevoli - reg. e tipo di comune | `DCCV_AVQ_FAMIGLIE` |

### Vita quotidiana e opinione dei cittadini (`Z0850DAI`): 188 dataflow

#### Uso del tempo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `174_321_DF_DCCV_ATTPRINC_1` | Sesso, età, titolo di studio, ampiezza della famiglia | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_10` | Attività - sesso, età | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_11` | Attività - sesso, rip. e tipo di comune | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_12` | Punti orari - sesso, titolo di studio | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_13` | Punti orari - sesso, posizione nel nucleo, condizione lavorativa | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_14` | Punti orari - sesso, età, rip. tipo di comune | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_2` | Sesso, cittadinanza | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_3` | Sesso, età, condizione lavorativa | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_5` | Sesso, età - reg. e tipo di comune | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_6` | Bambini, sesso, età | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_8` | Attività - sesso, titolo di studio, ampiezza della famiglia | `DCCV_ATTPRINC` |
| `174_321_DF_DCCV_ATTPRINC_9` | Attività - sesso, condizione lavorativa, posizione nel nucleo | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_1` | Sesso, età, titolo di studio, ampiezza della famiglia | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_10` | Attività - sesso, età | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_11` | Attività - sesso, rip. e tipo di comune | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_12` | Punti orari - sesso, titolo di studio | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_13` | Punti orari - sesso, posizione nel nucleo, condizione lavorativa | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_14` | Punti orari - sesso, età - rip. tipo di comune | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_2` | Sesso, cittadinanza | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_3` | Sesso, età, condizione lavorativa | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_5` | Sesso, età - reg. e tipo di comune | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_6` | Bambini, sesso, età | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_8` | Attività - sesso, titolo di studio, ampiezza della famiglia | `DCCV_ATTPRINC` |
| `174_322_DF_DCCV_ATTPRINC1_9` | Attività - sesso, condizione lavorativa, posizione nel nucleo | `DCCV_ATTPRINC` |
| `174_65_DF_DCCV_ASIMMETRIA_1` | Coppia con o senza figli, età della donna, titolo di studio dell'uomo e della donna, condizione lavorativa della coppia | `DCCV_ASIMMETRIA` |
| `174_65_DF_DCCV_ASIMMETRIA_2` | Coppia con o senza figli, età e posizione nella professione della donna, condizione lavorativa della coppia | `DCCV_ASIMMETRIA` |
| `174_65_DF_DCCV_ASIMMETRIA_3` | Coppia con figli, età della donna, età del figlio più piccolo, numero di figli, condizione lavorativa della coppia | `DCCV_ASIMMETRIA` |
| `174_65_DF_DCCV_ASIMMETRIA_4` | Coppia con o senza figli, età della donna e condizione lavorativa della coppia - reg. | `DCCV_ASIMMETRIA` |
| `174_65_DF_DCCV_ASIMMETRIA_5` | Coppia con donna di 65 anni e più, titolo di studio della donna, titolo di studio dell'uomo | `DCCV_ASIMMETRIA` |
| `174_65_DF_DCCV_ASIMMETRIA_6` | Coppia con donna di 65 anni e più - reg. | `DCCV_ASIMMETRIA` |
| `174_66_DF_DCCV_CONCHI_1` | Sesso, titolo di studio, ampiezza della famiglia | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_2` | Sesso, cittadinanza | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_3` | Sesso, condizione lavorativa | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_5` | Sesso, età - rip. e tipo di comune | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_6` | Bambini, sesso, età | `DCCV_CONCHI` |
| `174_66_DF_DCCV_CONCHI_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_1` | Sesso, titolo di studio, ampiezza della famiglia | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_2` | Sesso, cittadinanza | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_3` | Sesso, condizione lavorativa | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_5` | Sesso, età - rip. e tipo di comune | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_6` | Bambini, sesso, età | `DCCV_CONCHI` |
| `174_67_DF_DCCV_CONCHI1_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_CONCHI` |
| `174_80_DF_DCCV_COPPIE_1` | Coppia con o senza figli, età e titolo di studio della donna, condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_2` | Coppia con figli, età della donna, numero di figli e condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_3` | Coppia con figli, età della donna, età del figlio più piccolo e condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_4` | Coppia con o senza figli, età della donna e condizione lavorativa della coppia - rip. | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_5` | Coppia con o senza figli con donna di 25-64 anni, condizione lavorativa della coppia - reg. | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_6` | Coppia con donna di 65 anni e più, titolo di studio della donna | `DCCV_COPPIE` |
| `174_80_DF_DCCV_COPPIE_7` | Coppia con donna di 65 anni e più - reg. | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_1` | Coppia con o senza figli, età e titolo di studio della donna, condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_2` | Coppia con figli, età della donna, numero di figli e condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_3` | Coppia con figli, età della donna, età del figlio più piccolo e condizione lavorativa della coppia | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_4` | Coppia con o senza figli, età della donna e condizione lavorativa della coppia - rip. | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_5` | Coppia con o senza figli con donna di 25-64 anni, condizione lavorativa della coppia - reg. | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_6` | Coppia con donna di 65 anni e più, titolo di studio della donna | `DCCV_COPPIE` |
| `174_81_DF_DCCV_COPPIE1_7` | Coppia con donna di 65 anni e più - reg. | `DCCV_COPPIE` |
| `174_82_DF_DCCV_LUOGHI_1` | Sesso, titolo di studio, ampiezza della famiglia | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_10` | Punti orari - sesso, età - rip. tipo di comune | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_2` | Sesso, cittadinanza | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_3` | Sesso, condizione lavorativa | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_5` | Sesso, età - reg. tipo di comune | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_6` | Bambini, sesso, età | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_8` | Punti orari - sesso, titolo di studio | `DCCV_LUOGHI` |
| `174_82_DF_DCCV_LUOGHI_9` | Punti orari - sesso, posizione nel nucleo, condizione lavorativa | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_1` | Sesso, titolo di studio, ampiezza della famiglia | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_10` | Punti orari - sesso, età - rip. tipo di comune | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_2` | Sesso, cittadinanza | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_3` | Sesso, condizione lavorativa | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_4` | Sesso, stato civile, posizione nel nucleo | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_5` | Sesso, età - reg. tipo di comune | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_6` | Bambini, sesso, età | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_7` | Bambini, sesso, condizione lavorativa dei genitori - rip. e tipo di comune | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_8` | Punti orari - sesso, titolo di studio | `DCCV_LUOGHI` |
| `174_83_DF_DCCV_LUOGHI1_9` | Punti orari - sesso, posizione nel nucleo, condizione lavorativa | `DCCV_LUOGHI` |

#### Inquinamento, criminalità e rumore nella zona in cui si vive

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `33_291_DF_DCCV_PROBLZONRES_2_1` | Ampiezza familiare e tipologia familiare | `DCCV_PROBLZONRES_2` |
| `33_291_DF_DCCV_PROBLZONRES_2_2` | Numero di minori e numero di anziani in famiglia | `DCCV_PROBLZONRES_2` |
| `33_291_DF_DCCV_PROBLZONRES_2_3` | Sesso ed età del principale percettore di reddito | `DCCV_PROBLZONRES_2` |
| `33_291_DF_DCCV_PROBLZONRES_2_4` | Titolo di studio e condizione professionale del principale percettore | `DCCV_PROBLZONRES_2` |
| `33_291_DF_DCCV_PROBLZONRES_2_5` | Livello del reddito e abitazione in affitto o in proprietà | `DCCV_PROBLZONRES_2` |
| `33_291_DF_DCCV_PROBLZONRES_2_6` | Regioni e tipo di comune | `DCCV_PROBLZONRES_2` |

#### Uso e soddisfazione per i servizi di pubblica utilità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `82_87_DF_DCCV_AVQ_FAMIGLIE_100` | Difficoltà a raggiungere alcuni servizi | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_101` | Energia elettrica - regioni e tipo di comune | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_102` | Gas - regioni e tipo di comune | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_103` | Modulistica fiscale | `DCCV_AVQ_FAMIGLIE` |
| `83_63_DF_DCCV_AVQ_PERSONE_155` | Treno, pullman e autobus - età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_156` | Treno, pullman e autobus - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_157` | Treno, pullman e autobus - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_158` | Treno - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_159` | Pullman - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_160` | Autobus - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_161` | Tipo di certificato richiesto e autocertificazione - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_162` | Tipo di certificato richiesto e autocertificazione - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_163` | Tipo di certificato richiesto e autocertificazione - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_164` | Tipo di certificato richiesto e autocertificazione - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_165` | Tipo di certificato richiesto e autocertificazione - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_85_DF_DCCV_AVQ_PERSONE1_100` | Anagrafe, ASL - età | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_101` | Anagrafe, ASL - condizione professionale | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_102` | Anagrafe, ASL - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_103` | Anagrafe - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_104` | ASL - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_105` | Ufficio postale, banca - età | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_106` | Ufficio postale, banca - condizione professionale | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_107` | Ufficio postale, banca - posizione nella professione | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_108` | Ufficio postale - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |
| `83_85_DF_DCCV_AVQ_PERSONE1_109` | Banca - regioni e tipo di comune | `DCCV_AVQ_PERSONE1` |

#### Mobilità e altri problemi nella zona in cui si vive

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `82_87_DF_DCCV_AVQ_FAMIGLIE_104` | Mobilità e condizioni delle strade | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_105` | Altri problemi | `DCCV_AVQ_FAMIGLIE` |

#### Sport e amici

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_100` | Sport - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_101` | Sport - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_102` | Sport - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_103` | Sport - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_104` | Incontri con amici - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_105` | Incontri con amici - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_106` | Incontri con amici - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_107` | Incontri con amici - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Partecipazione politica

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_108` | Informazione politica - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_109` | Informazione politica - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_110` | Informazione politica - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_111` | Informazione politica - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_112` | Informazione politica (canale) - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_113` | Informazione politica (frequenza) - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_114` | Informazione politica (motivo) - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_115` | Discussione e attività politica - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_116` | Discussione e attività politica - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_117` | Discussione e attività politica - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_118` | Discussione e attività politica - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_119` | Discussione politica - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_122` | Attività politica - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Fiducia generalizzata

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_123` | Fiducia generalizzata e verso particolari persone - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_124` | Fiducia generalizzata e verso particolari persone - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_125` | Fiducia generalizzata e verso particolari persone - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_126` | Fiducia generalizzata e verso particolari persone - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_127` | Fiducia generalizzata - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_128` | Fiducia verso particolari persone - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Associazionismo e pratica religiosa

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_129` | Associazionismo - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_130` | Associazionismo - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_131` | Associazionismo - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_132` | Associazionismo - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_133` | Pratica religiosa - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_134` | Pratica religiosa - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_135` | Pratica religiosa - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_136` | Pratica religiosa - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Soddisfazione per la vita e il lavoro

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_137` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_138` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_139` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso - condizione professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_140` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_141` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_142` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso (valore medio e mediano) - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_143` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso (valore medio e mediano) - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_144` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso (valore medio e mediano) - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_145` | Grado di soddisfazione (da 0 - a 10) per la vita nel complesso (valore medio e mediano) - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_146` | Soddisfazione per alcuni aspetti - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_147` | Soddisfazione per alcuni aspetti - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_148` | Soddisfazione per alcuni aspetti - condizione professionale | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_149` | Soddisfazione per alcuni aspetti - posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_150` | Soddisfazione per alcuni aspetti - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_151` | Soddisfazione per il lavoro - età dettaglio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_152` | Soddisfazione per il lavoro - età, titolo di studio | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_153` | Soddisfazione per il lavoro - condizione e posizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_154` | Soddisfazione per il lavoro - ripartizioni e tipo di comune | `DCCV_AVQ_PERSONE` |

#### Volontariato

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `85_170_DF_DCSA_VOLON_ORG_1` | Sesso, appartenenza a più gruppi o associazioni, settore dell'organizzazione | `DCSA_VOLON_ORG` |
| `85_170_DF_DCSA_VOLON_ORG_2` | Sesso, motivo dell'attività gratuita | `DCSA_VOLON_ORG` |
| `85_170_DF_DCSA_VOLON_ORG_3` | Sesso, tipo di organizzazione | `DCSA_VOLON_ORG` |
| `85_170_DF_DCSA_VOLON_ORG_4` | Sesso, ricadute personali | `DCSA_VOLON_ORG` |
| `85_171_DF_DCSA_VOLON_ORG1_1` | Volontariato organizzato - Sesso, appartenenza a più gruppi o associazioni, settore dell'organizzazione | `DCSA_VOLON_ORG1` |
| `85_171_DF_DCSA_VOLON_ORG1_2` | Volontariato organizzato - Sesso, tipo di organizzazione | `DCSA_VOLON_ORG1` |
| `85_171_DF_DCSA_VOLON_ORG1_3` | Volontariato organizzato - Sesso, motivazioni | `DCSA_VOLON_ORG1` |
| `85_171_DF_DCSA_VOLON_ORG1_4` | Volontariato organizzato - Sesso, ricadute personali | `DCSA_VOLON_ORG1` |
| `85_83_DF_DCSA_VOLON_1` | Sesso, età | `DCSA_VOLON` |
| `85_83_DF_DCSA_VOLON_2` | Sesso, attività svolta | `DCSA_VOLON` |
| `85_83_DF_DCSA_VOLON_3` | Sesso, numero di anni di attività gratuita | `DCSA_VOLON` |
| `85_83_DF_DCSA_VOLON_4` | Titolo di studio, condizione lavorativa | `DCSA_VOLON` |
| `85_83_DF_DCSA_VOLON_5` | Ampiezza della famiglia e risorse economiche | `DCSA_VOLON` |
| `85_83_DF_DCSA_VOLON_6` | Regioni e tipo di comuni | `DCSA_VOLON` |
| `85_84_DF_DCSA_VOLON1_1` | Volontariato - Sesso, età e tipo di volontariato | `DCSA_VOLON1` |
| `85_84_DF_DCSA_VOLON1_2` | Attività volontaria - Sesso e tipo di volontariato | `DCSA_VOLON1` |
| `85_84_DF_DCSA_VOLON1_3` | Numero di anni di attività volontaria - Sesso e tipo di volontariato | `DCSA_VOLON1` |
| `85_84_DF_DCSA_VOLON1_4` | Volontariato - Titolo di studio, condizione lavorativa | `DCSA_VOLON1` |
| `85_84_DF_DCSA_VOLON1_5` | Volontariato - Ampiezza della famiglia e risorse economiche | `DCSA_VOLON1` |
| `85_84_DF_DCSA_VOLON1_6` | Volontariato - Regioni e tipo di comuni | `DCSA_VOLON1` |

### Pubblica Amministrazione (`Z1200PUB`): 161 dataflow

#### Pubbliche amministrazioni e istituzioni private

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `123_712_DF_DCAR_INDBILPER_1` | Indicatori di bilancio e dati sul personale delle unità istituzionali | `DCAR_INDBILPER` |
| `123_713_DF_DCAR_UI_1` | Numero e tipo di unità istituzionali | `DCAR_UI` |
| `123_840_DF_DCAR_INDCENS_PA_1` | Indicatori | `DCAR_INDCENS_PA` |
| `123_840_DF_DCAR_INDCENS_PA_2` | Funzionalità di alcuni servizi | `DCAR_INDCENS_PA` |
| `124_229_DF_DCAR_STATPATCC_1` | Stato patrimoniale delle camere di commercio (euro) | `DCAR_STATPATCC` |
| `124_231_DF_DCAR_ENTIST_1` | Entrate delle unità istituzionali locali (euro) | `DCAR_ENTIST` |
| `124_232_DF_DCAR_SPEIST_1` | Spese delle unità istituzionali locali (euro) | `DCAR_SPEIST` |
| `124_322_DF_DCAR_CONTECON_CC_1` | Conto economico delle camere di commercio (euro) | `DCAR_CONTECON_CC` |
| `124_722_DF_DCAR_CONTECON_ASLAO_1` | Conto economico delle Asl, aziende ospedaliere, aziende ospedaliere universitarie, Policlinici e IRCCS (migliaia di euro) | `DCAR_CONTECON_ASLAO` |
| `160_233_DF_DCAR_ENTPREVDIP_1` | Enti previdenziali - numero di dipendenti | `DCAR_ENTPREVDIP` |
| `160_234_DF_DCAR_ENTPREVSPE_1` | Enti previdenziali - spese (migliaia di euro) | `DCAR_ENTPREVSPE` |
| `160_235_DF_DCAR_ENTPREVENT_1` | Enti previdenziali - entrate (migliaia di euro) | `DCAR_ENTPREVENT` |
| `160_753_DF_DCAR_ENTPREVDIP_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - numero di dipendenti | `DCAR_ENTPREVDIP_PA` |
| `160_754_DF_DCAR_ENTPREVENT_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - entrate (migliaia di euro) | `DCAR_ENTPREVENT_PA` |
| `160_755_DF_DCAR_ENTPREVSPE_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - spese (migliaia di euro) | `DCAR_ENTPREVSPE_PA` |

#### Amministrazioni locali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `124_722_DF_DCAR_CONTECON_ASLAO_1` | Conto economico delle Asl, aziende ospedaliere, aziende ospedaliere universitarie, Policlinici e IRCCS (migliaia di euro) | `DCAR_CONTECON_ASLAO` |

#### Enti nazionali previdenza e assistenza sociale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `160_233_DF_DCAR_ENTPREVDIP_1` | Enti previdenziali - numero di dipendenti | `DCAR_ENTPREVDIP` |
| `160_234_DF_DCAR_ENTPREVSPE_1` | Enti previdenziali - spese (migliaia di euro) | `DCAR_ENTPREVSPE` |
| `160_235_DF_DCAR_ENTPREVENT_1` | Enti previdenziali - entrate (migliaia di euro) | `DCAR_ENTPREVENT` |
| `160_753_DF_DCAR_ENTPREVDIP_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - numero di dipendenti | `DCAR_ENTPREVDIP_PA` |
| `160_754_DF_DCAR_ENTPREVENT_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - entrate (migliaia di euro) | `DCAR_ENTPREVENT_PA` |
| `160_755_DF_DCAR_ENTPREVSPE_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - spese (migliaia di euro) | `DCAR_ENTPREVSPE_PA` |

#### Sanità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `43_237_DF_DCIS_STRSANDISTR_1` | Tipologia delle strutture sanitarie distrettuali | `DCIS_STRSANDISTR` |
| `43_237_DF_DCIS_STRSANDISTR_2` | Attività delle strutture sanitarie distrettuali | `DCIS_STRSANDISTR` |
| `49_37_DF_DCIS_PRESIDI1_1` | Strutture - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_10` | Posti letto per tipo di gestore - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_11` | Personale - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_2` | Posti letto per tipo di utenza e tipo di residenzialità | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_3` | Posti letto per tipo di utenza e funzione di protezione sociale | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_4` | Posti letto per tipo di utenza e livello di assistenza sanitaria | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_5` | Posti letto per tipo di utenza - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_6` | Posti letto per tipo di residenzialità - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_7` | Posti letto per funzione di protezione sociale - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_8` | Posti letto per livello di assistenza sanitaria - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_9` | Posti letto per natura giuridica del titolare e finanziamenti pubblici - reg. | `DCIS_PRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_1` | Ospiti dei presidi residenziali socio-assistenziali e socio-sanitari - Principali dati | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_10` | Minori dimessi per tipo di destinazione - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_11` | Adulti per età - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_12` | Adulti per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_13` | Adulti per carattere di residenzialità - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_14` | Adulti per funzione della protezione sociale - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_15` | Adulti per livello di assistenza sanitaria - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_16` | Anziani per età e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_17` | Anziani per tipo di residenzialità - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_18` | Anziani per genere e funzione della protezione sociale - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_19` | Anziani per genere e livello di assistenza sanitaria - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_2` | Minori per età - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_20` | Stranieri per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_21` | Stranieri minori per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_22` | Stranieri minori per tipo di disagio - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_23` | Stranieri minori per motivo ingresso - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_24` | Stranieri adulti per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_25` | Stranieri anziani per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_26` | Minori per provenienza - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_27` | Stranieri minori per provenienza - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_3` | Minori per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_4` | Minori per tipo di disagio - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_5` | Minori per tipo di residenzialità - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_6` | Minori per funzione della protezione sociale - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_7` | Minori per livello di assistenza sanitaria - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_8` | Minori per motivo di ingresso - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_9` | Minori per condizione di adottabilità - rip. | `DCIS_OSPITIPRESIDI1` |

#### Assistenza e Previdenza

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `46_812_DF_DCAR_PENSIONATI2_1` | Principali dati | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_2` | Importo mensile - prov. | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_3` | Età - prov. | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_4` | Indicatori - reg. | `DCAR_PENSIONATI2` |
| `46_813_DF_DCAR_PENSIONI2_1` | Principali dati | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_2` | Importo mensile - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_3` | Età del beneficiario - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_4` | Ivs e indennitarie - importo, settore e ex professione - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_5` | Ivs e indennitarie - età, settore e ex professione - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_6` | Indicatori - reg. | `DCAR_PENSIONI2` |
| `47_850_DF_DCIS_SERVSOCEDU1_1` | Indicatori - prov. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_2` | Servizi offerti dai comuni - reg. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_3` | Servizi offerti dai comuni - prov. e com. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_4` | Servizi offerti dai comuni - ambiti territoriali sociali (Ats) | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_5` | Servizi sul territorio - reg. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_6` | Servizi sul territorio - prov. e com. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_7` | Servizi sul territorio - ambiti territoriali sociali (Ats) | `DCIS_SERVSOCEDU1` |
| `47_940_DF_DCIS_SPESESERSOC1_1` | Indicatori - prov. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_2` | Spesa per ente gestore - reg. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_3` | Utenti e spesa - reg. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_4` | Utenti e spesa - prov. e com. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_5` | Utenti e spesa - Ambiti territoriali sociali (Ats) | `DCIS_SPESESERSOC1` |

#### Istruzione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `52_1044_DF_DCIS_SCUOLE_10` | Secondaria I grado - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_11` | Secondaria II grado - scuole, classi e studenti | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_12` | Secondaria II grado - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_13` | Secondaria II grado - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_14` | Secondaria II grado - diplomati | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_15` | Secondaria II grado - ripetenti per anno di corso | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_2` | Infanzia - scuole, classi, bambini | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_3` | Infanzia - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_4` | Infanzia - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_5` | Primaria - scuole, classi e alunni | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_6` | Primaria - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_7` | Primaria - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_8` | Secondaria I grado - scuole, classi e alunni | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_9` | Secondaria I grado - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `56_1135_DF_DCIS_DOCENTI1_1` | Docenti universitari | `DCIS_DOCENTI1` |
| `56_190_DF_DCIS_LAUREATI_1` | Laureati | `DCIS_LAUREATI` |
| `56_258_DF_DCIS_IMMATRIC_1` | Immatricolati | `DCIS_IMMATRIC` |
| `56_259_DF_DCIS_ISCRITTI_1` | Iscritti | `DCIS_ISCRITTI` |

#### Cultura e sport

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `60_3_DF_DCIS_ARCHIVIST_1` | Attività svolte | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_2` | Superficie per destinazione di uso | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_3` | Tipologia di materiale conservato | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_4` | Utenti per motivo | `DCIS_ARCHIVIST` |
| `60_3_DF_DCIS_ARCHIVIST_5` | Ricerche per tipologia | `DCIS_ARCHIVIST` |

#### Giustizia

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `72_155_DF_DCAR_NUM_PROC_CIV_1` | Movimento | `DCAR_NUM_PROC_CIV` |
| `72_155_DF_DCAR_NUM_PROC_CIV_2` | Sopravvenuti per Distretto di Corte di Appello | `DCAR_NUM_PROC_CIV` |
| `72_158_DF_DCAR_PROC_CIV_1` | Procedimenti civili - lavoro, previdenza e assistenza obbligatorie | `DCAR_PROC_CIV` |
| `73_173_DF_DCCV_DETENUTI_1` | Reati | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_2` | Età | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_3` | Luogo di nascita | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_4` | Provenienza geografica | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_5` | Posizione giuridica | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_6` | Capienza delle strutture e detenuti ogni 100 posti | `DCCV_DETENUTI` |
| `73_230_DF_DCCV_AUTVITTPS_1` | Sesso, età, cittadinanza | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_2` | Stranieri - paesi di cittadinanza | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_3` | Sesso, età - reg. | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_4` | Cittadinanza - reg. | `DCCV_AUTVITTPS` |
| `73_342_DF_DCCV_SEGNALAZPS_1` | Segnalazioni in totale | `DCCV_SEGNALAZPS` |
| `73_342_DF_DCCV_SEGNALAZPS_2` | Segnalazioni relative a minori | `DCCV_SEGNALAZPS` |
| `73_58_DF_DCCV_CONDCRIM1_1` | Reati, natura del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_10` | Intervallo fra delitto e sentenza, reati, ufficio di giudizio | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_11` | Reati commessi, ufficio giudiziario, anno del commesso reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_12` | Dettaglio reati commessi, età al momento del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_13` | Dettaglio reati commessi - reg. | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_2` | Reati, misure di sicurezza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_3` | Reati, età al momento del reato più grave | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_4` | Reati, ufficio di giudizio, intervallo fra reato e sentenza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_5` | Dettaglio reati, precedenti penali | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_6` | Natura del reato, età al momento del reato più grave | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_7` | Ufficio di giudizio, distretto di corte d'appello | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_8` | Misure di sicurezza, distretto di corte d'appello | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_9` | Distretto di corte d'appello, età al momento del reato più grave - Minori | `DCCV_CONDCRIM1` |
| `73_59_DF_DCCV_CONDGEO1_1` | Reati, ufficio giudiziario, anno del commesso reato | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_10` | Provenienza geografica italiana, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_11` | Provenienza geografica italiana - reg | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_12` | Provenienza geografica italiana - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_13` | Provenienza geografica estera, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_14` | Provenienza geografica estera - rip. | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_2` | Reati, provenienza geografica estera | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_3` | Reati - reg. | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_4` | Reati, ufficio giudiziario - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_5` | Reati, pena inflitta, periodo reclusione - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_6` | Reati, provenienza geografica - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_7` | Dettaglio reati, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_8` | Dettaglio reati, pena inflitta, periodo reclusione | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_9` | Dettaglio reati, reati concorrenti | `DCCV_CONDGEO1` |
| `73_67_DF_DCCV_DELITTIPS_1` | Tipo di reato | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_2` | Tipo, identità dell'autore, commessi durante l'anno - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_3` | Con autore noto, tipo e periodo del commesso delitto | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_4` | Con autore noto e periodo del commesso delitto - prov. | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_5` | Delitti di cui si è scoperto l'autore, tipo - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_6` | Delitti di cui si è scoperto l'autore, tipo | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_7` | Delitti di cui si è scoperto l'autore - prov. | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_8` | Tasso di delittuosità - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_9` | Tasso di delittuosità - prov | `DCCV_DELITTIPS` |
| `74_171_DF_DCAR_PROC_AMM_1` | Procedimenti | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_2` | Consiglio di stato | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_3` | Consiglio di giustizia amministrativa per la Regione siciliana | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_4` | Serie interrotte | `DCAR_PROC_AMM` |
| `74_172_DF_DCAR_DEC_AMM_1` | Decisioni | `DCAR_DEC_AMM` |
| `74_172_DF_DCAR_DEC_AMM_2` | Consiglio di stato - serie interrotte | `DCAR_DEC_AMM` |
| `76_177_DF_DCAR_PROTESTI_1` | Protesti | `DCAR_PROTESTI` |
| `76_177_DF_DCAR_PROTESTI_2` | Territorio di iscrizione | `DCAR_PROTESTI` |
| `77_47_DF_DCAR_ATT_NOTAR_1` | Atti notarili | `DCAR_ATT_NOTAR` |
| `77_68_DF_DCAR_CONV_ATT_NOT_1` | Convenzioni contenute negli atti notarili | `DCAR_CONV_ATT_NOT` |

### Prezzi (`Z0400PRI`): 148 dataflow

#### Prezzi dei prodotti agricoli

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_12_DF_DCSP_PREZZIAGR_1` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_10` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_11` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_12` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_2` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_3` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_4` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_5` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_6` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_7` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_8` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_9` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2020) | `DCSP_PREZZIAGR` |
| `DF_BULK_PREVIOUSBA` | Basi precedenti | `VIRTUALDSD` |

#### Indici dei prezzi alla produzione delle costruzioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `143_1043_DF_DCSC_INDPREPROCOSTR_1` | Prezzi alla produzione delle costruzioni (base 2015) | `DCSC_INDPREPROCOSTR` |
| `143_1043_DF_DCSC_INDPREPROCOSTR_2` | Prezzi alla produzione delle costruzioni (base 2021) | `DCSC_INDPREPROCOSTR` |

#### Indice dei prezzi all'importazione - dati mensili

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `143_222_DF_DCSC_PREIMPIND_1` | Prezzi all'importazione - Dati mensili (base 2015) | `DCSC_PREIMPIND` |
| `143_222_DF_DCSC_PREIMPIND_2` | Prezzi all'importazione - Dati mensili (base 2021) | `DCSC_PREIMPIND` |

#### Prezzi delle abitazioni (Ipab)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `143_497_DF_DCSP_IPAB_1` | Trimestrali dal 2010 al 2024 (base 2015) | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_2` | Medie annue dal 2010 al 2024 (base 2015) | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_3` | Pesi dal 2010 | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_4` | Trimestrali dal 2010 al 2016 (base 2010) | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_5` | Medie annue dal 2010 al 2016 (base 2010) | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_6` | Trimestrali dal 2010 (base 2025) | `DCSP_IPAB` |
| `143_497_DF_DCSP_IPAB_7` | Medie annue dal 2010 (base 2025) | `DCSP_IPAB` |

#### Prezzi al consumo per le famiglie di operai e impiegati (Foi)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `144_107_DF_DCSP_FOI3_1` | Foi - pesi sino al 2010 | `DCSP_FOI3` |
| `144_110_DF_DCSP_FOI1_1` | Foi - mensili sino al 2010 (base 1995) | `DCSP_FOI1` |
| `144_118_DF_DCSP_FOI2_1` | Foi - medie annue sino al 2010 (base 1995) | `DCSP_FOI2` |
| `169_15_DF_DCSP_FOI1B2010_1` | Foi - mensili dal 2011 al 2015 (base 2010) | `DCSP_FOI1B2010` |
| `169_28_DF_DCSP_FOI2B2010_1` | Foi - medie annue dal 2011 al 2015 (base 2010) | `DCSP_FOI2B2010` |
| `169_30_DF_DCSP_FOI3B2010_1` | Foi – pesi dal 2011 al 2015 | `DCSP_FOI3B2010` |
| `169_745_DF_DCSP_FOI1B2015_1` | Foi - mensili dal 2016 (base 2015) | `DCSP_FOI1B2015` |
| `169_746_DF_DCSP_FOI2B2015_1` | Foi - medie annue dal 2016 (base 2015) | `DCSP_FOI2B2015` |
| `169_747_DF_DCSP_FOI3B2015_1` | Foi - pesi dal 2016 | `DCSP_FOI3B2015` |
| `169_748_DF_DCSP_FOI1B2025_1` | Foi - mensili dal 2026 (base 2025) - Ecoicop 2 | `DCSP_FOI1B2025` |
| `169_748_DF_DCSP_FOI1B2025_2` | Foi - mensili dal 1996 al 2025 (basi 1995, 2010, 2015) - Ecoicop 2 | `DCSP_FOI1B2025` |
| `169_749_DF_DCSP_FOI3EC2_1` | Foi - pesi dal 1996 - Ecoicop 2 | `DCSP_FOI3EC2` |
| `169_750_DF_DCSP_FOI2B2025_1` | Foi - medie annue dal 1996 al 2025 (basi 1995, 2010, 2015) - Ecoicop 2 | `DCSP_FOI2B2025` |
| `DF_BULK_DCSP_FOI1B2010_TB4` | Tabelle dei coefficienti di raccordo dalla base precedente alla base 2010 | `VIRTUALDSD` |
| `DF_BULK_DCSP_FOI1B2015_NUTS3` | Tabella dei coefficienti di raccordo dalla base precedente alla base 2010 e alla base 2015 - per provincia | `VIRTUALDSD` |
| `DF_BULK_DCSP_FOI1B2015_TB4` | Splicing coefficients from base 1995 to base 2010 and from base 2010 to base 2015 | `VIRTUALDSD` |
| `DF_BULK_DCSP_FOI1B2025_TB1` | Tabelle dei coefficienti di raccordo dalla base 1995 al 2010 - base 2010 al 2015 - base 2015 al 2025 - Codici Ecoicop 2 | `VIRTUALDSD` |

#### Prezzi al consumo per l’intera collettività (Nic)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `144_125_DF_DCSP_NICDUE_1` | Classificazione Coicop (2 cifre) (base dicembre 1998) - prov. | `DCSP_NICDUE` |
| `144_125_DF_DCSP_NICDUE_2` | Tipologie di prodotto (base 1995) | `DCSP_NICDUE` |
| `144_125_DF_DCSP_NICDUE_3` | Classificazione Coicop (5 cifre) (base 1995) | `DCSP_NICDUE` |
| `144_126_DF_DCSP_NICTRE_1` | Tipologie di prodotto | `DCSP_NICTRE` |
| `144_126_DF_DCSP_NICTRE_2` | Classificazione Coicop (5 cifre) | `DCSP_NICTRE` |
| `144_180_DF_DCSP_NICUNOB_1` | Classificazione Coicop (2 cifre) (base dicembre 1998) | `DCSP_NICUNOB` |
| `144_180_DF_DCSP_NICUNOB_2` | Tipologie di prodotto (base 1995) | `DCSP_NICUNOB` |
| `144_180_DF_DCSP_NICUNOB_3` | Classificazione Coicop (5 cifre) (base 1995) | `DCSP_NICUNOB` |
| `167_33_DF_DCSP_NICUNOBB2010_1` | Tipologie di prodotto | `DCSP_NICUNOBB2010` |
| `167_33_DF_DCSP_NICUNOBB2010_2` | Classificazione Coicop (3 cifre) - prov. | `DCSP_NICUNOBB2010` |
| `167_33_DF_DCSP_NICUNOBB2010_3` | Classificazione Coicop (5 cifre) | `DCSP_NICUNOBB2010` |
| `167_34_DF_DCSP_NICDUEB2010_1` | Tipologie di prodotto | `DCSP_NICDUEB2010` |
| `167_34_DF_DCSP_NICDUEB2010_2` | Classificazione Ecoicop (3 cifre) - prov. | `DCSP_NICDUEB2010` |
| `167_34_DF_DCSP_NICDUEB2010_3` | Classificazione Ecoicop (5 cifre) | `DCSP_NICDUEB2010` |
| `167_35_DF_DCSP_NICTREB2010_1` | Tipologie di prodotto | `DCSP_NICTREB2010` |
| `167_35_DF_DCSP_NICTREB2010_2` | Classificazione Coicop (3 cifre) - reg. | `DCSP_NICTREB2010` |
| `167_35_DF_DCSP_NICTREB2010_3` | Classificazione Coicop (5 cifre) | `DCSP_NICTREB2010` |
| `167_742_DF_DCSP_NIC2B2015_1` | Prezzi al consumo per l’intera collettività (Nic) - medie annue dal 2016 (base 2015) - Principali dati | `DCSP_NIC2B2015` |
| `167_742_DF_DCSP_NIC2B2015_2` | Tipologie di prodotto | `DCSP_NIC2B2015` |
| `167_742_DF_DCSP_NIC2B2015_3` | Classificazione Ecoicop (3 cifre) - prov. | `DCSP_NIC2B2015` |
| `167_742_DF_DCSP_NIC2B2015_4` | Classificazione Ecoicop (5 cifre) | `DCSP_NIC2B2015` |
| `167_743_DF_DCSP_DCSP_NIC3EC2_3` | Classificazione ECOICOP vers.2 (6 cifre) | `DCSP_NIC3EC2` |
| `167_743_DF_DCSP_NIC3B2015_1` | Prezzi al consumo per l’intera collettività (Nic) - pesi dal 2016 - Principali dati | `DCSP_NIC3B2015` |
| `167_743_DF_DCSP_NIC3B2015_2` | Tipologie di prodotto | `DCSP_NIC3B2015` |
| `167_743_DF_DCSP_NIC3B2015_3` | Classificazione Ecoicop (5 cifre) | `DCSP_NIC3B2015` |
| `167_744_DF_DCSP_NIC1B2015_1` | Prezzi al consumo per l’intera collettività (Nic) - mensili dal 2016 (base 2015) - Principali dati | `DCSP_NIC1B2015` |
| `167_744_DF_DCSP_NIC1B2015_2` | Tipologie di prodotto | `DCSP_NIC1B2015` |
| `167_744_DF_DCSP_NIC1B2015_3` | Classificazione Ecoicop (3 cifre) - prov. | `DCSP_NIC1B2015` |
| `167_744_DF_DCSP_NIC1B2015_4` | Classificazione Ecoicop (5 cifre) | `DCSP_NIC1B2015` |
| `167_745_DF_DCSP_NIC1B2025_1` | Prezzi al consumo per l’intera collettività (Nic) - mensili dal 2026 (base 2025) - Principali dati | `DCSP_NIC1B2025` |
| `167_745_DF_DCSP_NIC1B2025_2` | Tipologie di prodotto | `DCSP_NIC1B2025` |
| `167_745_DF_DCSP_NIC1B2025_3` | Classificazione Ecoicop 2 (3 cifre) - prov. | `DCSP_NIC1B2025` |
| `167_745_DF_DCSP_NIC1B2025_4` | Classificazione Ecoicop 2 (5 cifre) | `DCSP_NIC1B2025` |
| `167_745_DF_DCSP_NIC1B2025_5` | Prezzi al consumo per l’intera collettività (Nic) - mensili dal 1996 al 2025 (basi 1995, 2010, 2015) - Ecoicop 2 | `DCSP_NIC1B2025` |
| `167_745_DF_DCSP_NIC1B2025_6` | Prezzi al consumo per l’intera collettività (Nic) - mensili - tutte le basi - Ecoicop 2 | `DCSP_NIC1B2025` |
| `167_746_DF_DCSP_NIC3EC2_1` | Prezzi al consumo per l’intera collettività (Nic) - Principali dati | `DCSP_NIC3EC2` |
| `167_746_DF_DCSP_NIC3EC2_2` | Tipologie di prodotto | `DCSP_NIC3EC2` |
| `167_747_DCSP_NIC2B2025_1` | Prezzi al consumo per l’intera collettività (Nic) - medie annue dal 1996 al 2025 (basi 1995, 2010, 2015) - Ecoicop 2 | `DCSP_NIC2B2025` |
| `DF_BULK_DCSP_NIC1B2015_NUTS1` | Tabella dei coefficienti di raccordo da base dicembre 1998 a base 2010 e da base 2010 a base 2015 - per ripartizione | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_NUTS2` | Tabella dei coefficienti di raccordo da base dicembre 1998 a base 2010 e da base 2010 a base 2015 - per regione | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_NUTS3` | Tabella dei coefficienti di raccordo dalla base precedente alla base 2010 e dalla base 2010 alla base 2015, per provincia | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_RECONNIC` | RICOSTRUZIONE STORICA DEGLI INDICI DEI PREZZI AL CONSUMO PER L'INTERA COLLETTIVITA' (NIC) IN BASE 2015 =100 PER GLI ANNI 1996-2015 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_SPLICECO` | Tabella dei coefficienti di raccordo da base Dicembre 1998 a base 2010 e da base 2010 a base 2015 per ECOICOP per area geografica | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_SPLICI` | Tabella dei coefficienti di raccordo da base 2010 a base 2015 per aggregati speciali e per area geografica | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_TB2` | Tabella di corrispondenza classificazione e coefficienti di raccordo da base 1995 a base 2010 e da base 2010 a base 2015 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2015_TB3` | Aggregati speciali NIC - Coefficienti di raccordo da base 1995 a base 2010 e da base 2010 a base 2015 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2025_TB1` | Tabelle dei coefficienti di raccordo dalla base 1995 al 2010 - base 2010 al 2015 - base 2015 al 2025 - Codici Ecoicop 2 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2025_TB2` | Tabelle dei coefficienti di raccordo dalla base 1995 al 2010 - base 2010 al 2015 - base 2015 al 2025 - Tipologie di prodotto | `VIRTUALDSD` |
| `DF_BULK_DCSP_NIC1B2025_TB3` | Tabelle dei coefficienti di raccordo da base 2015 a base 2025 per regione (Ecoicopv2) | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICDUEB2010_CPI` | Ricostruzione storica degli indici dei prezzi al consumo per l'intera collettività (NIC) in base 2010=100 per gli anni 1996-2010 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICDUEB2010_TB2` | Tabella di corrispondenza classificazione e coefficienti di raccordo da base 1995 a base 2010 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICDUEB2010_TB3` | Tabelle dei coefficienti di raccordo dalla base precedente a base 2010 per ripartizione geografica, regione, provincia e aggregati speciali | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICUNOBB2010_CPI` | Ricostruzione storica degli indici dei prezzi al consumo per l'intera collettività (NIC) in base 2010=100 per gli anni 1996-2010 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICUNOBB2010_NIC` | Dettaglio composizione degli aggregati speciali NIC | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICUNOBB2010_TB2` | Tabella di corrispondenza classificazione e coefficienti di raccordo da base 1995 a base 2010 | `VIRTUALDSD` |
| `DF_BULK_DCSP_NICUNOBB2010_TB3` | Tabelle dei coefficienti di raccordo dalla base precedente a base 2010 per ripartizione geografica, regione, provincia e aggregati speciali | `VIRTUALDSD` |

#### Prezzi alla produzione dell'industria

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `145_360_DF_DCSC_PREZZPIND_1_1` | Prezzi alla produzione dell'industria - mensili (base 2015) | `DCSC_PREZZPIND_1` |
| `145_360_DF_DCSC_PREZZPIND_1_2` | Mensili (base 2010) | `DCSC_PREZZPIND_1` |
| `145_360_DF_DCSC_PREZZPIND_1_3` | Mensili (base 2005) | `DCSC_PREZZPIND_1` |
| `145_360_DF_DCSC_PREZZPIND_1_4` | Prezzi alla produzione dell'industria - mensili (base 2021) | `DCSC_PREZZPIND_1` |

#### Costi di costruzione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `145_361_DF_DCSC_FABBRESID_1_1` | Fabbricato residenziale e capannone industriale - mensili (base 2015) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_2` | Tronco stradale con tratto in galleria - mensili (base 2015) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_3` | Tronchi stradali - serie interrotta - mensili (base 2015) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_4` | Fabbricato residenziale - mensili (base 2010) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_5` | Tronchi stradali - mensili (base 2010) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_6` | Fabbricato residenziale dal 2000 al 2012 (base 2005) - mensili | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_7` | Fabbricato residenziale e capannone industriale - mensili (base 2021) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_8` | Tronco stradale con tratto in galleria - mensili (base 2021) | `DCSC_FABBRESID_1` |
| `145_361_DF_DCSC_FABBRESID_1_9` | Tronchi stradali - serie interrotta - mensili (base 2015) | `DCSC_FABBRESID_1` |

#### Tipologie omogenee di lavorazioni (TOL)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `145_362_DCSC_INDICITOL_1` | Tipologie omogenee di lavorazioni (TOL) - mensili (base 2022) | `DCSC_INDICITOL` |

#### Prezzi alla produzione dei servizi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `145_376_DF_DCSC_PREZPRODSERV_1_1` | Trimestrali business to business dal 2006 al 2023 (base 2015) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_2` | Medie annue business to business dal 2006 al 2023 (base 2015) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_3` | Trimestrali business to business dal 2006 al 2017 (base 2010) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_4` | Medie annue business to business dal 2006 al 2017 (base 2010) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_5` | Trimestrali business to business dal 2006 al 2012 (base 2006) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_6` | Medie annue business to business dal 2006 al 2012 (base 2006) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_7` | Trimestrali business to business dal 2006 (base 2021) | `DCSC_PREZPRODSERV_1` |
| `145_376_DF_DCSC_PREZPRODSERV_1_8` | Trimestrali business to all dal 2006 (base 2021) | `DCSC_PREZPRODSERV_1` |

#### Prezzi al consumo armonizzati per i paesi dell'Unione europea (Ipca)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `168_261_DF_DCSP_IPCATC2_1` | Ipca - medie annue a tassazione costante (base 2005) | `DCSP_IPCATC2` |
| `168_2_DF_DCSP_IPCA1_1` | Classificazione Coicop (4 cifre) | `DCSP_IPCA1` |
| `168_2_DF_DCSP_IPCA1_2` | Aggregati speciali | `DCSP_IPCA1` |
| `168_2_DF_DCSP_IPCA1_3` | Mensili per classi di spesa (base 2005) | `DCSP_IPCA1` |
| `168_2_DF_DCSP_IPCA1_4` | Trimestrali per classi di spesa (base 2005) | `DCSP_IPCA1` |
| `168_306_DF_DCSP_IPCATC1_1` | Ipca - mensili a tassazione costante (base 2005) | `DCSP_IPCATC1` |
| `168_307_DF_DCSP_IPCATC1B2025_1` | Ipca a tassazione costante mensili dal 2006 (base 2025)- Ecoicop 2 | `DCSP_IPCATC1B2025` |
| `168_5_DF_DCSP_IPCA2_1` | Classificazione Coicop (4 cifre) | `DCSP_IPCA2` |
| `168_5_DF_DCSP_IPCA2_2` | Aggregati speciali | `DCSP_IPCA2` |
| `168_5_DF_DCSP_IPCA2_3` | Medie annue per classi di spesa (base 2005) | `DCSP_IPCA2` |
| `168_6_DF_DCSP_IPCA3_1` | Classificazione Ecoicop (4 cifre) | `DCSP_IPCA3` |
| `168_6_DF_DCSP_IPCA3_2` | Aggregati speciali | `DCSP_IPCA3` |
| `168_6_DF_DCSP_IPCA3_3` | Classi di spesa (dal 2005) | `DCSP_IPCA3` |
| `168_756_DF_DCSP_IPCATC1B2015_1` | Ipca - mensili a tassazione costante (base 2015) | `DCSP_IPCATC1B2015` |
| `168_757_DF_DCSP_IPCATC2B2015_1` | Ipca - medie annue a tassazione costante (base 2015) | `DCSP_IPCATC2B2015` |
| `168_758_DF_DCSP_IPCA2B2015_1` | Classificazione Ecoicop (4 cifre) | `DCSP_IPCA2B2015` |
| `168_758_DF_DCSP_IPCA2B2015_2` | Aggregati speciali (5 cifre) | `DCSP_IPCA2B2015` |
| `168_758_DF_DCSP_IPCA2B2015_3` | Classi di spesa (dal 2005) | `DCSP_IPCA2B2015` |
| `168_760_DF_DCSP_IPCA1B2015_1` | Classificazione Ecoicop (4 cifre) | `DCSP_IPCA1B2015` |
| `168_760_DF_DCSP_IPCA1B2015_2` | Aggregati speciali (5 cifre) | `DCSP_IPCA1B2015` |
| `168_760_DF_DCSP_IPCA1B2015_3` | Classi di spesa | `DCSP_IPCA1B2015` |
| `168_761_DF_DCSP_IPCA1B2025_3` | Ipca trimestrali - classi di spesa (dal 2005) | `DCSP_IPCA1B2025` |
| `168_762_DF_DCSP_IPCA2B2025_1` | Ipca - medie annue dal 1996 (base 2025) - Ecoicop 2 | `DCSP_IPCA2B2025` |
| `168_762_DF_DCSP_IPCA2B2025_2` | Ipca medie annue - classi di spesa (dal 2005) | `DCSP_IPCA2B2025` |
| `168_7_DF_DCSP_IPCA3EC2_1` | Ipca – Classificazione ECOICOP vers.2 (4 cifre) | `DCSP_IPCA3EC2` |
| `168_7_DF_DCSP_IPCA3EC2_2` | Ipca – Aggregati speciali | `DCSP_IPCA3EC2` |
| `168_7_DF_DCSP_IPCA3EC2_3` | Ipca pesi- classi di spesa (dal 2005) | `DCSP_IPCA3EC2` |

#### Z0400PRI.DCSP_IPCA1B2025

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `168_761_DF_DCSP_IPCA1B2025_1` | Ecoicop 2 classificazione (4 cifre) | `DCSP_IPCA1B2025` |
| `168_761_DF_DCSP_IPCA1B2025_2` | Aggregati speciali (5 cifre) | `DCSP_IPCA1B2025` |

### Istruzione e formazione (`Z0820EDU`): 141 dataflow

#### Scuole (serie interrotte)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `158_149_DF_DCIS_INFANZIA_1` | Scuole, classi e bambini | `DCIS_INFANZIA` |
| `158_149_DF_DCIS_INFANZIA_2` | Insegnanti delle scuole statali | `DCIS_INFANZIA` |
| `158_150_DF_DCIS_PRIMARIA_1` | Scuole, classi e alunni | `DCIS_PRIMARIA` |
| `158_150_DF_DCIS_PRIMARIA_2` | Insegnanti delle scuole statali | `DCIS_PRIMARIA` |
| `158_151_DF_DICIS_SCUOLSEC1_1` | Scuole, classi e alunni | `DICIS_SCUOLSEC1` |
| `158_151_DF_DICIS_SCUOLSEC1_2` | Insegnanti delle scuole statali | `DICIS_SCUOLSEC1` |
| `158_260_DF_DCIS_SCUOLESECOND2_1` | Scuole, classi e studenti | `DCIS_SCUOLESECOND2` |
| `158_260_DF_DCIS_SCUOLESECOND2_2` | Insegnanti delle scuole statali | `DCIS_SCUOLESECOND2` |
| `DF_BULK_SCHOOLSSER` | Scuole serie 2002-2009 | `VIRTUALDSD` |

#### Disabilità e scuola

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `159_17_DF_DCIS_ALUNNIDIS_1` | Alunni con disabilità | `DCIS_ALUNNIDIS` |
| `159_18_DF_DCIS_SCUOLEDIS_1` | Scuole con alunni con disabilità e figure per l'integrazione | `DCIS_SCUOLEDIS` |
| `159_19_DF_DCIS_SCUOLESORDI_1` | Scuole con alunni con sordità e presenza comunicatori | `DCIS_SCUOLESORDI` |
| `56_77_DF_DCIS_SANSCUOLE_1` | Scuole per presenza di barriere architettoniche | `DCIS_SANSCUOLE` |
| `56_77_DF_DCIS_SANSCUOLE_2` | Scuole con alunni con disabilità e postazioni informatiche adattate | `DCIS_SANSCUOLE` |

#### Caratteristiche degli studenti e transizione al lavoro

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `392_584_DF_DCCV_TRANSIZ_DOTT_DEM_1` | Cittadinanza, età | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_584_DF_DCCV_TRANSIZ_DOTT_DEM_2` | Stato civile | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_584_DF_DCCV_TRANSIZ_DOTT_DEM_3` | Titolo conseguito nei termini, area disciplinare | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_584_DF_DCCV_TRANSIZ_DOTT_DEM_4` | Fonte di finanziamento durante il dottorato | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_584_DF_DCCV_TRANSIZ_DOTT_DEM_5` | Titolo di studio del padre e della madre | `DCCV_TRANSIZ_DOTT_DEM` |
| `392_585_DF_DCCV_TRANSIZ_DOTT_REDDITO_1` | Retribuzioni per residenza e area disciplinare | `DCCV_TRANSIZ_DOTT_REDDITO` |
| `392_585_DF_DCCV_TRANSIZ_DOTT_REDDITO_2` | Retribuzione e tipo di occupazione | `DCCV_TRANSIZ_DOTT_REDDITO` |
| `392_585_DF_DCCV_TRANSIZ_DOTT_REDDITO_3` | Dottori, ore settimanali lavorate e tipo di occupazione | `DCCV_TRANSIZ_DOTT_REDDITO` |
| `392_586_DF_DCCV_TRANSIZ_DOTT_MOBILITA_1` | Periodi di formazione all'estero, area disciplinare | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_586_DF_DCCV_TRANSIZ_DOTT_MOBILITA_2` | Periodi di formazione all'estero, occupazione, sesso | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_586_DF_DCCV_TRANSIZ_DOTT_MOBILITA_3` | Intenzione di lasciare l'Italia | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_586_DF_DCCV_TRANSIZ_DOTT_MOBILITA_4` | Residenti all'estero, occupazione, sesso | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_586_DF_DCCV_TRANSIZ_DOTT_MOBILITA_5` | Residenti all'estero, area disciplinare | `DCCV_TRANSIZ_DOTT_MOBILITA` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_1` | Condizione occupazionale, sesso, residenza | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_2` | Condizione occupazionale, area disciplinare | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_3` | Settore di impiego, tipo di occupazione | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_4` | Attività economica | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_5` | Professione | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_6` | Coerenza tra l'attività lavorativa e il dottorato | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_636_DF_DCCV_TRANSIZ_DOTT_OCCUPAZ_7` | Attività di ricerca e sviluppo | `DCCV_TRANSIZ_DOTT_OCCUPAZ` |
| `392_708_DF_DCCV_TRANSIZ_DOTT_SODDIS_1` | Ricerca di lavoro e occupazione attuale | `DCCV_TRANSIZ_DOTT_SODDIS` |
| `392_708_DF_DCCV_TRANSIZ_DOTT_SODDIS_2` | Tipo di occupazione e orario desiderati | `DCCV_TRANSIZ_DOTT_SODDIS` |
| `392_708_DF_DCCV_TRANSIZ_DOTT_SODDIS_3` | Luogo di lavoro desiderato e preferenza per lavoro di ricerca | `DCCV_TRANSIZ_DOTT_SODDIS` |
| `392_708_DF_DCCV_TRANSIZ_DOTT_SODDIS_4` | Soddisfazione (da 0 a 10) per il lavoro e il dottorato | `DCCV_TRANSIZ_DOTT_SODDIS` |
| `612_933_DF_DCCV_LAU_DEM_FORM_1` | Tipo di diploma | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_2` | Giudizio (da 0 a 10) sui fattori di scelta ateneo | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_3` | Gruppo di laurea | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_4` | Partecipazione Erasmus | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_5` | Laurea precedente | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_6` | Iscrizione ad altra formazione | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_7` | Conclusa altra formazione | `DCCV_LAU_DEM_FORM` |
| `612_933_DF_DCCV_LAU_DEM_FORM_8` | Titolo di studio del padre e della madre | `DCCV_LAU_DEM_FORM` |
| `612_937_DF_DCCV_LAU_RIC_1` | Ricerca di lavoro in Italia o all'estero (occupati e non) | `DCCV_LAU_RIC` |
| `612_937_DF_DCCV_LAU_RIC_2` | Occupazione e orario desiderati (occupati e non) | `DCCV_LAU_RIC` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_1` | Gruppo di laurea e condizione occupazionale | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_2` | Gruppo di laurea e professione | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_3` | Gruppo di laurea e reddito mensile | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_4` | Tipo di occupazione | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_5` | Attività economica e settore di impiego | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_6` | Soddisfazione per il lavoro | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_7` | Regione di residenza e condizione occupazionale | `DCCV_LAU_OCCUP_RED` |
| `612_939_DF_DCCV_LAU_OCCUP_RED_8` | Regione di residenza e reddito mensile | `DCCV_LAU_OCCUP_RED` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_1` | Tipo di diploma | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_10` | Iscrizione a università - sesso e tipo di diploma | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_11` | Iscrizione a università - regione di dimora abituale | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_12` | Iscrizione a studi terziari non universitari - sesso e tipo di diploma | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_13` | Iscrizione a studi terziari non universitari - regione di dimora abituale | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_2` | Natura giuridica della scuola e soddisfazione | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_3` | Età all'intervista | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_4` | Cittadinanza e familiari coabitanti | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_5` | Regione di dimora abituale | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_6` | Titolo di studio del padre e della madre | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_7` | Iscrizione ad un qualsiasi tipo di corso post-diploma | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_8` | Iscrizione a corsi di formazione professionale - sesso e tipo di diploma | `DCCV_DIPL_DEM_FORM` |
| `613_934_DF_DCCV_DIPL_DEM_FORM_9` | Iscrizione a corsi di formazione professionale - regione di dimora abituale | `DCCV_DIPL_DEM_FORM` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_1` | Sesso e tipo di diploma | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_10` | Regione e retribuzione | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_2` | Professione CP2011 | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_3` | Tipo di occupazione e ore di lavoro | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_4` | Settore d'impiego e attività economica | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_5` | Retribuzione e tipo di diploma | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_6` | Retribuzione e tipo di occupazione | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_7` | Utilità del diploma | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_8` | Soddisfazione per il lavoro (punteggio medio) | `DCCV_DIPL_OCCUP_REDD` |
| `613_935_DF_DCCV_DIPL_OCCUP_REDD_9` | Regione e condizione occupazionale | `DCCV_DIPL_OCCUP_REDD` |
| `613_936_DF_DCCV_DIPL_RIC_1` | Ricerca di lavoro e occupazione attuale | `DCCV_DIPL_RIC` |
| `613_936_DF_DCCV_DIPL_RIC_2` | Ricerca di lavoro e regione di dimora abituale | `DCCV_DIPL_RIC` |
| `613_936_DF_DCCV_DIPL_RIC_3` | Occupazione, orario e luogo di lavoro desiderati | `DCCV_DIPL_RIC` |
| `DF_BULK_HIGHSCHOOL` | Diplomati serie 1998-2007 | `VIRTUALDSD` |
| `DF_BULK_UNIVERSITY_DEGREE` | Laureati serie 1998-2007 | `VIRTUALDSD` |

#### Scuole

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `52_1044_DF_DCIS_SCUOLE_1` | Scuole - Principali dati | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_10` | Secondaria I grado - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_11` | Secondaria II grado - scuole, classi e studenti | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_12` | Secondaria II grado - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_13` | Secondaria II grado - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_14` | Secondaria II grado - diplomati | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_15` | Secondaria II grado - ripetenti per anno di corso | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_2` | Infanzia - scuole, classi, bambini | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_3` | Infanzia - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_4` | Infanzia - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_5` | Primaria - scuole, classi e alunni | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_6` | Primaria - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_7` | Primaria - indicatori scolastici | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_8` | Secondaria I grado - scuole, classi e alunni | `DCIS_SCUOLE` |
| `52_1044_DF_DCIS_SCUOLE_9` | Secondaria I grado - insegnanti delle scuole statali | `DCIS_SCUOLE` |
| `52_1045_DF_DCIS_SCUOLE1_1` | Scuole - Principali dati | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_10` | Secondaria I grado - indicatori scolastici | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_11` | Secondaria II grado - scuole, classi e studenti | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_12` | Secondaria II grado - insegnanti delle scuole statali | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_13` | Secondaria II grado - indicatori scolastici | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_14` | Secondaria II grado - diplomati | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_15` | Secondaria II grado - ripetenti per anno di corso | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_2` | Infanzia - scuole, classi, bambini | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_3` | Infanzia - insegnanti delle scuole statali | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_4` | Infanzia - indicatori scolastici | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_5` | Primaria - scuole, classi e alunni | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_6` | Primaria - insegnanti delle scuole statali | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_7` | Primaria - indicatori scolastici | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_8` | Secondaria I grado - scuole, classi e alunni | `DCIS_SCUOLE1` |
| `52_1045_DF_DCIS_SCUOLE1_9` | Secondaria I grado - insegnanti delle scuole statali | `DCIS_SCUOLE1` |

#### Popolazione 15 anni e oltre per titolo di studio - regolamento precedente (fino al 2020)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `52_1194_DF_DCCV_POPTIT1_UNT2020_1` | Popolazione per titolo di studio e età | `DCCV_POPTIT1_UNT2020` |
| `52_1194_DF_DCCV_POPTIT1_UNT2020_2` | Popolazione per titolo di studio e regioni | `DCCV_POPTIT1_UNT2020` |
| `52_1194_DF_DCCV_POPTIT1_UNT2020_3` | Popolazione per titolo di studio - italiani e stranieri | `DCCV_POPTIT1_UNT2020` |

#### Giovani dai 18 ai 24 anni d'età che abbandonano prematuramente gli studi - regolamento precedente (fino al 2020)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `52_1203_DF_DCCV_ESL_UNT2020_1` | Giovani dai 18 ai 24 anni d'età che abbandonano prematuramente gli studi - regolamento precedente (fino al 2020) - Principali dati | `DCCV_ESL_UNT2020` |
| `52_1203_DF_DCCV_ESL_UNT2020_2` | Condizione professionale | `DCCV_ESL_UNT2020` |
| `52_1203_DF_DCCV_ESL_UNT2020_3` | Valori assoluti | `DCCV_ESL_UNT2020` |

#### Università

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `56_1045_DF_DCIS_ISCRITTI_COM_A_1` | Iscritti per sesso | `DCIS_ISCRITTI_COM_A` |
| `56_1045_DF_DCIS_ISCRITTI_COM_A_2` | Iscritti per cittadinanza | `DCIS_ISCRITTI_COM_A` |
| `56_1045_DF_DCIS_ISCRITTI_COM_A_3` | Iscritti per gruppo di corsi di laurea | `DCIS_ISCRITTI_COM_A` |
| `56_1046_DF_DCIS_ISCRITTI_COM_R_1` | Iscritti per sesso | `DCIS_ISCRITTI_COM_R` |
| `56_1046_DF_DCIS_ISCRITTI_COM_R_2` | Iscritti per cittadinanza | `DCIS_ISCRITTI_COM_R` |
| `56_1046_DF_DCIS_ISCRITTI_COM_R_3` | Iscritti per gruppo di corsi di laurea | `DCIS_ISCRITTI_COM_R` |
| `56_1135_DF_DCIS_DOCENTI1_1` | Docenti universitari | `DCIS_DOCENTI1` |
| `56_188_DF_DCIS_DOCENTI_1` | Docenti universitari 2007-2011 | `DCIS_DOCENTI` |
| `56_189_DF_INDUNIV_1` | Indicatori sull' università | `INDUNIV` |
| `56_190_DF_DCIS_LAUREATI_1` | Laureati | `DCIS_LAUREATI` |
| `56_190_DF_DCIS_LAUREATI_2` | Laureati (2007-2009) | `DCIS_LAUREATI` |
| `56_258_DF_DCIS_IMMATRIC_1` | Immatricolati | `DCIS_IMMATRIC` |
| `56_259_DF_DCIS_ISCRITTI_1` | Iscritti | `DCIS_ISCRITTI` |
| `56_259_DF_DCIS_ISCRITTI_2` | Iscritti per tipologia e regione dell'ateneo (2008-2010) | `DCIS_ISCRITTI` |
| `56_259_DF_DCIS_ISCRITTI_3` | Iscritti per regione dell'ateneo e di residenza (2008-2010) | `DCIS_ISCRITTI` |
| `56_857_DF_DCIS_IMMATRIC1_1` | Immatricolati | `DCIS_IMMATRIC1` |
| `56_857_DF_DCIS_IMMATRIC1_2` | Immatricolati (2008-2010) | `DCIS_IMMATRIC1` |
| `56_858_DF_DCIS_ISCRITTI1_1` | Iscritti | `DCIS_ISCRITTI1` |
| `56_858_DF_DCIS_ISCRITTI1_2` | Iscritti per tipologia e regione dell'ateneo (2008-2010) | `DCIS_ISCRITTI1` |
| `56_858_DF_DCIS_ISCRITTI1_3` | Iscritti per regione dell'ateneo e di residenza (2008-2010) | `DCIS_ISCRITTI1` |
| `DF_BULK_UNIVERSITY` | Università serie 2002-2007 | `VIRTUALDSD` |

### Censimento industria, istituzioni pubbliche e non profit 2011 (`Z1410IMP_CENS2011`): 141 dataflow

#### Dati strutturali sulle Imprese 2011

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CEN2011_DICA_ACD` | Occupazione delle imprese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ADIPP` | Dipendenti delle imprese per tipologia di beneficiari di sgravi contributivi | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ADIPW1` | Dipendenti delle imprese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_AESTC` | Lavoratori esterni delle imprese per periodo di attività e compensi percepiti | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_AESTL` | Lavoratori esterni delle imprese per tipologia di lavoratore | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_AIND` | Indipendenti delle imprese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_AINT` | Lavoratori temporanei delle imprese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUE1` | Imprese e risorse umane | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEABR` | Abruzzo | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEBAS2` | Basilicata | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUECAL` | Calabria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUECAM` | Campania | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEEMI` | Emilia-Romagna | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEFRI` | Friuli-Venezia Giulia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUELAZ` | Lazio | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUELIG` | Liguria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUELOM` | Lombardia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEMAR` | Marche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEMOL` | Molise | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEPIE` | Piemonte | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEPUG` | Puglia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUESAR` | Sardegna | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUESIC` | Sicilia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUETAA` | Trentino Alto Adige / Südtirol | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUETOS` | Toscana | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEUMB` | Umbria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEVDA` | Valle d'Aosta / Vallée d'Aoste | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEVEN` | Veneto | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUL` | Unità locali e addetti delle unità locali - Dati sino al livello comunale e per Sistema locale del lavoro 2001 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAULOCC` | Occupazione delle unità locali delle imprese | `VIRTUALDSD` |

#### Istituzioni Pubbliche 2011

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CEN2011_DICA_IPICTDCOM` | Dotazione di risorse ICT - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPICTDNP` | Dotazione di risorse ICT | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPICTUCOM` | Utilizzo di risorse ICT - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPICTUNP` | Utilizzo di risorse ICT | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPIF` | Attività formativa del personale 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPO` | Occupazione per tipologia contrattuale, regime orario e classe di età 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPQLTFCOM` | Sostenibilità ambientale - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPQLTFNP` | Sostenibilità ambientale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPQLTGCOM` | Salute e sicurezza nei luoghi di lavoro e trasparenza - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPQLTGNP` | Salute e sicurezza nei luoghi di lavoro e trasparenza | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPSTRIPCOM` | Istituzioni, risorse umane e genere - dati comunali 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPSTRIPNP` | Istituzioni, risorse umane e genere 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPSTRULCOM` | Unità locali, risorse umane e genere - dati comunali 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPSTRULNP` | Unità locali, risorse umane e genere 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_IPSUL` | Unità locali, funzioni e servizi offerti | `VIRTUALDSD` |

#### Approfondimenti sulle Imprese 2011

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CEN2011_DICA_MPSCUM` | Capitale umano - Dati sino al livello regionale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSFIN1` | Finanza - Dati sino al livello provinciale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSINN1` | Innovazione - Dati sino al livello regionale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSINT1` | Internazionalizzazione - Dati sino al livello regionale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSMER` | Competitività e mercato - Dati sino al livello provinciale | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSPCGDEM` | Proprietà, controllo, gestione - caratteristiche demografiche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSPCGEVP1` | Proprietà, controllo, gestione - eventi precedenti | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSPCGTOT1` | Proprietà, controllo, gestione | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_MPSRLZ1` | Relazioni tra imprese - Dati sino al livello regionale | `VIRTUALDSD` |

#### Istituzioni Non Profit 2011

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CEN2011_DICA_N01BCOM` | Risorse economiche - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01C` | Risorse umane 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01CCOM` | Risorse umane - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01GCOM` | Caratteristiche istituzione - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01P` | Periodo assunzione forma giuridica | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01PB` | Periodo assunzione forma giuridica e risorse economiche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01PCOM` | Periodo assunzione forma giuridica - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01SS` | Attività prevalente e secondaria 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N02M` | Mission 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N02MCOM` | Mission - municipal level | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N02S` | Servizi offerti | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N02SCOM` | Servizi offerti - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03ACOM` | Tipo di attività economica - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03FCOM` | Tipologia di finanziamento prevalente - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03G` | Caratteristiche istituzione 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03OCOM` | Orientamento dell'istituzione - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03S` | Servizi offerti | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N04E` | Entrate | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N04ECOM` | Entrate - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N04U` | Uscite | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N04UCOM` | Uscite - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05B` | Risorse economiche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05C` | Categorie professionali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05CB` | Categorie professionali e risorse economiche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05CCOM` | Categorie professionali - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05GCOM` | Istituzioni lavoratori dipendenti e lavoratori esterni - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05W` | Lavoratori dipendenti e lavoratori esterni 2011, 2015 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N05WCOM` | Tipo contratto e regime orario dei dipendenti - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06ECOM` | Titolo di studio dei volontari - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06GCOM` | Istituzioni con volontari - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06I` | Istituzioni con volontari | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06PCOM` | Condizione occupazionale dei volontari - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06T` | Volontari | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N06YCOM` | Classe di età dei volontari - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N07A` | Struttura | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N07ACOM` | Struttura - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N07B` | Entrate ed uscite | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N07BCOM` | Entrate ed uscite - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08C` | Tipologia di contatti diretti per raccolta fondi | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08CCOM` | Tipologia di contatti diretti per raccolta fondi - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08M` | Modalità raccolta fondi | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08MCOM` | Modalità raccolta fondi - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08S` | Strumenti comunicazione | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N08SCOM` | Strumenti comunicazione - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09AG` | Forme aggregative | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09AGCOM` | Forme aggregative - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09AZ` | Ambito azione | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09AZCOM` | Ambito azione - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09CC` | Contratti, convenzioni | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09CCCOM` | Contratti, convenzioni - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09PI` | Patti, intese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N09PICOM` | Patti, intese - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N10G` | Risorse umane | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N10GCOM` | Risorse umane - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N10N` | Periodo assunzione forma giuridica, numerosità | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N10NCOM` | Periodo assunzione forma giuridica, numerosità - dati comunali | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N11EU1` | Modalità di attività, entrate, uscite | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N11G1` | Struttura | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N12G` | Periodo assunzione forma giuridica, orientamento istituzione | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N12SS` | Attività secondaria, servizi offerti | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N13F` | Adesione forme aggregative, strumenti comunicazione | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N13G` | Periodo assunzione forma giuridica, tipologia affiliazioni | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N14E` | Entrate | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N14G` | Tipologia di disagio | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N14S` | Attività secondaria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVNPPROV` | Settore di attività (ICNPO), forma giuridica e classe di addetti - Dati fino al livello comunale | `VIRTUALDSD` |

#### Dati di sintesi 2011

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CEN2011_DICA_TRASVABR` | Abruzzo | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVBAS` | Basilicata | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVCAL` | Calabria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVCAM` | Campania | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVEMI` | Emilia-Romagna | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVFRI` | Friuli-Venezia Giulia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVLAZ` | Lazio | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVLIG` | Liguria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVLOM` | Lombardia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVMAR` | Marche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVMOL` | Molise | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVPIE` | Piemonte | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVPROV` | Sedi e risorse umane | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVPUG` | Puglia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVSAR` | Sardegna | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVSIC` | Sicilia | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVTAA` | Trentino Alto Adige / Südtirol | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVTOS` | Toscana | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVUMB` | Umbria | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVVDA` | Valle d'Aosta / Vallée d'Aoste | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_TRASVVEN` | Veneto | `VIRTUALDSD` |

### FOCUS (`ZZ_FOCUS`): 125 dataflow

#### Giovani

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `150_915_DF_DCCV_TAXOCCU1_YOUTH_1` | Giovani - Tasso di occupazione - dati annuali e trimestrali | `DCCV_TAXOCCU1` |
| `150_916_DF_DCCV_TAXATVT1_YOUTH_1` | Tasso di attività - dati annuali e trimestrali | `DCCV_TAXATVT1` |
| `22_289_DF_DCIS_POPRES1_YOUNG` | Tutti i comuni per singola età e stato civile - Giovani | `DCIS_POPRES1` |
| `25_1242_DF_DCCV_FERTINT1_1_YOUTH` | Persone 18-49 anni che hanno intenzione di avere un figlio - giovani | `DCCV_FERTINT1` |
| `272_1164_DF_DCCV_RELAZ_PARENT_6_YOUTH` | Prossimità abitativa - sesso, età - giovani | `DCCV_RELAZ_PARENT` |
| `272_1164_DF_DCCV_RELAZ_PARENT_8_YOUTH` | Tipo e frequenza dei contatti - sesso, età - giovani | `DCCV_RELAZ_PARENT` |
| `532_930_DF_DCCV_POPCOND1_YOUNG` | Popolazione per condizione professionale - Giovani | `DCCV_POPCOND1` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_4_YOUTH` | Monogenitori - sesso, età, stato civile - giovani | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_8_YOUTH` | Persone sole - sesso, età, stato civile - giovani | `DCCV_AVQ_FAMIGLIE` |
| `82_87_DF_DCCV_AVQ_FAMIGLIE_YOUTH` | Coppie con figli - giovani | `DCCV_AVQ_FAMIGLIE` |
| `83_63_DF_DCCV_AVQ_PERSONE_120_YOUTH` | Giovani che vivono in famiglia - Giovani | `DCCV_AVQ_PERSONE1` |

#### Violenza sulle donne

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `73_1071_DF_DCCV_IMPUTATI_A_10` | Reati violenti - luogo di nascita, classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_11` | Reati violenti - sesso, luogo di nascita, classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_12` | Reati violenti - classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_13` | Reati violenti - luogo di nascita | `DCCV_IMPUTATI_A` |
| `73_1072_DF_DCCV_IMPUTATI_M_10` | Reati violenti - luogo di nascita, classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_11` | Reati violenti - sesso, luogo di nascita, classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_12` | Reati violenti - classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_13` | Reati violenti - luogo di nascita | `DCCV_IMPUTATI_M` |
| `73_230_DF_DCCV_AUTVITTPS_5` | Delitti violenti, sesso, età, cittadinanza | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_6` | Delitti violenti, sesso, età - reg. | `DCCV_AUTVITTPS` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_13` | Reati violenti, tipo di comune | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_14` | Reati violenti, distretto corte d'appello, mese di definizione | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_15` | Reati violenti, mese di definizione, numero autori | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_16` | Reati violenti, delitti concorrenti | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_17` | Reati violenti, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_18` | Reati violenti, intervallo tra iscrizione e definizione del reato, Distretto corte d'Appello | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_19` | Reati violenti dopo la decisione del PM, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_20` | Reati violenti, autore ignoto, tipo di comune | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_21` | Reati violenti, identità autore, mese di accadimento | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_22` | Reati violenti, tipo di decisione | `DCCV_PROCEEDCRIME_M` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_14` | Reati violenti, tipo di comune | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_15` | Reati violenti, distretto corte d'appello, mese di definizione | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_16` | Reati violenti, mese di definizione, numero autori | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_17` | Reati violenti, delitti concorrenti | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_18` | Reati violenti, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_19` | Reati violenti, intervallo tra iscrizione e definizione del reato, Distretto corte d'Appello | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_20` | Reati violenti dopo la decisione del PM, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_21` | Reati violenti, autore ignoto, tipo di comune | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_22` | Reati violenti, identità autore, mese di accadimento | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_23` | Reati violenti, tipo di decisione | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_24` | Reati violenti, identità autore, definizione del reato - prov. | `DCCV_PROCEEDCRIME_A` |
| `73_58_DF_DCCV_CONDCRIM1_14` | Reati violenti, natura del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_15` | Reati violenti, misure di sicurezza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_16` | Reati violenti per condannati con precedenti penali, età al momento del reato più grave | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_17` | Reati violenti, ufficio di giudizio, intervallo fra reato e sentenza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_18` | Reati violenti, precedenti penali | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_19` | Intervallo fra delitto e sentenza, reati violenti, ufficio di giudizio | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_20` | Reati violenti commessi, ufficio giudiziario, anno del commesso reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_21` | Reati violenti commessi, età al momento del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_22` | Reati violenti commessi - reg. | `DCCV_CONDCRIM1` |
| `73_59_DF_DCCV_CONDGEO1_15` | Reati violenti, ufficio giudiziario, anno del commesso delitto | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_16` | Reati violenti, provenienza geografica estera | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_17` | Reati violenti - reg. | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_18` | Reati violenti, ufficio giudiziario - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_19` | Reati violenti, pena inflitta, periodo reclusione - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_20` | Reati violenti, provenienza geografica - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_21` | Reati violenti, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_22` | Reati violenti, pena inflitta, periodo reclusione | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_23` | Reati violenti, delitti concorrenti | `DCCV_CONDGEO1` |
| `78_1112_DF_DCCV_VIOL_CARAT_1` | Tipo di autore e regione | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_10` | Tipo di autore, titolo di studio della donna | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_11` | Tipo di autore, condizione professionale della donna | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_2` | Dettaglio tipo di violenza e tipo di autore | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_3` | Cittadinanza, età | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_4` | Cittadinanza, condizione professionale | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_5` | Cittadinanza, titolo di studio | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_6` | Cittadinanza, stato civile | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_7` | Cittadinanza, presenza di limitazioni nelle attività quotidiane | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_8` | Tipo di autore, età della donna | `DCCV_VIOL_CARAT` |
| `78_1112_DF_DCCV_VIOL_CARAT_9` | Tipo di autore, stato civile della donna | `DCCV_VIOL_CARAT` |
| `78_1121_DF_DCCV_1522_VITTIME_1` | Vittime – sesso, classi età, regione | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_10` | Vittime - sesso, motivo contatto, regione | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_11` | Vittime - sesso, presenza figli | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_12` | Vittime con figli -sesso, violenza assistita/subita figli | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_13` | Vittime con figli che assistono - sesso, violenza assistita figli, reazioni figli | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_14` | Vittime - sesso, tipo violenza, stato d’animo della vittima | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_2` | Vittime – sesso, classi età, cittadinanza | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_3` | Vittime – sesso, titolo di studio, denuncia e motivo del ritiro | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_4` | Vittime – sesso, stato civile, tipo violenza | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_5` | Vittime – sesso, stato civile, regione | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_6` | Vittime - sesso, stato occupazionale, denuncia/non denuncia | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_7` | Vittime - sesso, denuncia/non denuncia, regione | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_8` | Vittime - sesso, tipo violenza, regione | `DCCV_1522_VITTIME` |
| `78_1121_DF_DCCV_1522_VITTIME_9` | Vittime - sesso, tipo violenza, stato occupazionale | `DCCV_1522_VITTIME` |
| `78_1161_DF_DCCV_RUOLIGEN_1` | Accordo o accettabilità di almeno uno stereotipo - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_10` | Accettabilità violenza nella coppia - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_11` | Accettabilità violenza nella coppia - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_12` | Accettabilità violenza nella coppia - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_13` | Percezione diffusione violenza nella coppia - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_14` | Percezione diffusione violenza nella coppia - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_15` | Percezione diffusione violenza nella coppia - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_16` | Indicazione di alcune cause della violenza nella coppia - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_17` | Indicazione di alcune cause della violenza nella coppia - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_18` | Indicazione di alcune cause della violenza nella coppia - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_19` | Cosa si consiglierebbe a una donna che ha subito violenza dal compagno - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_2` | Accordo o accettabilità di almeno uno stereotipo - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_20` | Cosa si consiglierebbe a una donna che ha subito violenza dal compagno - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_21` | Cosa si consiglierebbe a una donna che ha subito violenza dal compagno - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_3` | Accordo o accettabilità di almeno uno stereotipo - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_4` | Opinioni su ruoli tradizionali - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_5` | Opinioni su ruoli tradizionali - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_6` | Opinioni su ruoli tradizionali - reg. | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_7` | Opinioni su violenza sessuale - età | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_8` | Opinioni su violenza sessuale - titolo di studio | `DCCV_RUOLIGEN` |
| `78_1161_DF_DCCV_RUOLIGEN_9` | Opinioni su violenza sessuale - reg. | `DCCV_RUOLIGEN` |
| `78_1205_DF_DCCV_1522UTENTI4_1` | Motivi della chiamata, sesso, nazionalità, regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_10` | Modalità di conoscenza del 1522 (%) - chiamate valide | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_11` | Caratteristiche della violenza - sesso, nazionalità , regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_12` | Caratteristiche della violenza (%) - chiamate valide | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_13` | Esito della telefonata - sesso, nazionalità, regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_2` | Motivo della chiamata (%) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_3` | Tipologia utenti– sesso, nazionalità, regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_4` | Tipologia di utenza (%) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_5` | Presenza disabilità - sesso , regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_6` | Presenza disabilità (%) - chiamate valide | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_7` | Orientamento sessuale - sesso, regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_8` | Orientamento sessuale (%) - chiamate valide | `DCCV_1522UTENTI4` |
| `78_1205_DF_DCCV_1522UTENTI4_9` | Modalità di conoscenza del 1522 - nazionalità , regione (chiamate valide) | `DCCV_1522UTENTI4` |
| `78_1260_DF_DCCV_CAV1_1` | Distribuzione territoriale dei centri antiviolenza rispondenti alla rilevazione | `DCCV_CAV1` |
| `78_1260_DF_DCCV_CAV1_2` | Centri antiviolenza per territorio di competenza - regioni | `DCCV_CAV1` |
| `78_1260_DF_DCCV_CAV1_3` | Centri antiviolenza per adesione al 1522, reperebilità H24, presenza di segreteria telefonica, numero verde, carta dei servizi - regioni | `DCCV_CAV1` |
| `78_1260_DF_DCCV_CAV1_4` | Centri antiviolenza per servizi erogati e soggetto erogatore - ripartizioni geografiche | `DCCV_CAV1` |
| `78_1260_DF_DCCV_CAV1_5` | Centri antiviolenza per applicazione di una metodologia di valutazione del rischio e metodologia applicata | `DCCV_CAV1` |
| `78_1260_DF_DCCV_CAV1_8` | Personale dei centri antiviolenza | `DCCV_CAV1` |

### Giustizia e sicurezza (`Z0840JUS`): 116 dataflow

#### Giustizia civile

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `72_155_DF_DCAR_NUM_PROC_CIV_1` | Movimento | `DCAR_NUM_PROC_CIV` |
| `72_155_DF_DCAR_NUM_PROC_CIV_2` | Sopravvenuti per Distretto di Corte di Appello | `DCAR_NUM_PROC_CIV` |
| `72_158_DF_DCAR_PROC_CIV_1` | Procedimenti civili - lavoro, previdenza e assistenza obbligatorie | `DCAR_PROC_CIV` |
| `DF_BULK_PROTECTION` | Tutela, affidamento e adozioni dei minori e Procedimenti civili serie interrrotte 1990-2007 | `VIRTUALDSD` |

#### Giustizia penale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `73_1071_DF_DCCV_IMPUTATI_A_1` | Iscritti presso le procure per tipo di decisione | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_2` | Imputati - età, luogo di nascita | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_3` | Imputati - luogo del primo reato iscritto nel procedimento, luogo di nascita | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_4` | Imputati per numero di tipologie di reato | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_5` | Imputati per numero di reati | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_6` | Imputati per tipologia di reato - luogo di nascita, classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_7` | Imputati per tipologia di reato - sesso, luogo di nascita, classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_8` | Imputati per tipologia reato - valori per 100.000 abitanti per classe di età | `DCCV_IMPUTATI_A` |
| `73_1071_DF_DCCV_IMPUTATI_A_9` | Imputati per tipologia reato - luogo di nascita | `DCCV_IMPUTATI_A` |
| `73_1072_DF_DCCV_IMPUTATI_M_1` | Iscritti presso le procure per tipo di decisione | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_2` | Imputati - sesso, età, luogo di nascita | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_3` | Imputati - luogo del primo reato iscritto nel procedimento, luogo di nascita | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_4` | Imputati per numero di tipologie di reato | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_5` | Imputati per numero di reati | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_6` | Imputati per tipologia di reato - luogo di nascita (regione), classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_7` | Imputati per tipologia di reato - sesso, luogo di nascita, classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_8` | Imputati per tipologia reato - valori per 100.000 abitanti per classe di età | `DCCV_IMPUTATI_M` |
| `73_1072_DF_DCCV_IMPUTATI_M_9` | Imputati per tipologia reato - valori per 100.000 abitanti per regione | `DCCV_IMPUTATI_M` |
| `73_1187_DF_DCCV_ALTRIDELPS_1` | In totale e per centomila abitanti | `DCCV_ALTRIDELPS` |
| `73_1187_DF_DCCV_ALTRIDELPS_2` | Per mese del commesso delitto | `DCCV_ALTRIDELPS` |
| `73_160_DF_DCAR_NUM_PROC_PEN_1` | Procedimenti penali | `DCAR_NUM_PROC_PEN` |
| `73_173_DF_DCCV_DETENUTI_1` | Reati | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_2` | Età | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_3` | Luogo di nascita | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_4` | Provenienza geografica | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_5` | Posizione giuridica | `DCCV_DETENUTI` |
| `73_173_DF_DCCV_DETENUTI_6` | Capienza delle strutture e detenuti ogni 100 posti | `DCCV_DETENUTI` |
| `73_230_DF_DCCV_AUTVITTPS_1` | Sesso, età, cittadinanza | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_2` | Stranieri - paesi di cittadinanza | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_3` | Sesso, età - reg. | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_4` | Cittadinanza - reg. | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_7` | Autori di delitto - sesso, età, cittadinanza - prov. | `DCCV_AUTVITTPS` |
| `73_230_DF_DCCV_AUTVITTPS_8` | Vittime di delitto - sesso, età, cittadinanza - prov. | `DCCV_AUTVITTPS` |
| `73_342_DF_DCCV_SEGNALAZPS_1` | Segnalazioni in totale | `DCCV_SEGNALAZPS` |
| `73_342_DF_DCCV_SEGNALAZPS_2` | Segnalazioni relative a minori | `DCCV_SEGNALAZPS` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_1` | Procedimenti e reati, tipo di comune | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_10` | Dettaglio reati, identità autore, mese di accadimento | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_11` | Dettaglio reati, intervallo medio e mediano tra iscrizione e definizione del procedimento | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_12` | Procedimenti in totale, dettaglio reati, tipo di decisione | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_2` | Procedimenti e reati al momento della decisione del PM - minori - Principali dati | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_3` | Procedimenti, Distretto corte d'Appello, mese di definizione | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_4` | Procedimenti, mese di definizione, numero autori | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_5` | Procedimenti, delitti concorrenti | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_6` | Procedimenti, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_7` | Procedimenti, dettaglio reati, intervallo tra iscrizione e definizione del reato, Distretto corte d'Appello | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_8` | Reati, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_M` |
| `73_436_DF_DCCV_PROCEEDCRIME_M_9` | Reati, autore ignoto, tipo di comune | `DCCV_PROCEEDCRIME_M` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_1` | Procedimenti e reati, tipo di comune | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_10` | Dettaglio reati, identità autore, mese di accadimento | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_11` | Dettaglio reati, intervallo medio e mediano tra iscrizione e definizione del procedimento | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_12` | Procedimenti in totale, dettaglio reati, tipo di decisione | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_13` | Dettaglio reati, identità autore, definizione del reato | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_2` | Procedimenti e reati al momento della decisione del PM - adulti - Principali dati | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_3` | Procedimenti, Distretto corte d'Appello, mese di definizione | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_4` | Procedimenti, mese di definizione, numero autori | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_5` | Procedimenti, delitti concorrenti | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_6` | Procedimenti, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_7` | Procedimenti, dettaglio reati, intervallo tra iscrizione e definizione del reato, Distretto corte d'Appello | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_8` | Reati, intervallo tra iscrizione e definizione del reato | `DCCV_PROCEEDCRIME_A` |
| `73_440_DF_DCCV_PROCEEDCRIME_A_9` | Reati, autore ignoto, tipo di comune | `DCCV_PROCEEDCRIME_A` |
| `73_58_DF_DCCV_CONDCRIM1_1` | Reati, natura del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_10` | Intervallo fra delitto e sentenza, reati, ufficio di giudizio | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_11` | Reati commessi, ufficio giudiziario, anno del commesso reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_12` | Dettaglio reati commessi, età al momento del reato | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_13` | Dettaglio reati commessi - reg. | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_2` | Reati, misure di sicurezza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_3` | Reati, età al momento del reato più grave | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_4` | Reati, ufficio di giudizio, intervallo fra reato e sentenza | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_5` | Dettaglio reati, precedenti penali | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_6` | Natura del reato, età al momento del reato più grave | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_7` | Ufficio di giudizio, distretto di corte d'appello | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_8` | Misure di sicurezza, distretto di corte d'appello | `DCCV_CONDCRIM1` |
| `73_58_DF_DCCV_CONDCRIM1_9` | Distretto di corte d'appello, età al momento del reato più grave - Minori | `DCCV_CONDCRIM1` |
| `73_59_DF_DCCV_CONDGEO1_1` | Reati, ufficio giudiziario, anno del commesso reato | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_10` | Provenienza geografica italiana, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_11` | Provenienza geografica italiana - reg | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_12` | Provenienza geografica italiana - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_13` | Provenienza geografica estera, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_14` | Provenienza geografica estera - rip. | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_2` | Reati, provenienza geografica estera | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_3` | Reati - reg. | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_4` | Reati, ufficio giudiziario - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_5` | Reati, pena inflitta, periodo reclusione - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_6` | Reati, provenienza geografica - Minori | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_7` | Dettaglio reati, età | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_8` | Dettaglio reati, pena inflitta, periodo reclusione | `DCCV_CONDGEO1` |
| `73_59_DF_DCCV_CONDGEO1_9` | Dettaglio reati, reati concorrenti | `DCCV_CONDGEO1` |
| `73_67_DF_DCCV_DELITTIPS_1` | Tipo di reato | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_2` | Tipo, identità dell'autore, commessi durante l'anno - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_3` | Con autore noto, tipo e periodo del commesso delitto | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_4` | Con autore noto e periodo del commesso delitto - prov. | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_5` | Delitti di cui si è scoperto l'autore, tipo - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_6` | Delitti di cui si è scoperto l'autore, tipo | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_7` | Delitti di cui si è scoperto l'autore - prov. | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_8` | Tasso di delittuosità - grandi comuni | `DCCV_DELITTIPS` |
| `73_67_DF_DCCV_DELITTIPS_9` | Tasso di delittuosità - prov | `DCCV_DELITTIPS` |
| `DF_BULK_CRIMESINTO` | Delitti in totale e delitti commessi da autori noti, per tipo di delitto – Anni 1983-2003 | `VIRTUALDSD` |
| `DF_BULK_CRIMESPERS` | Delitti, persone e condannati serie 1985-2008 | `VIRTUALDSD` |
| `DF_BULK_REPORTSOFP` | Segnalazioni relative a persone e a minori denunciati, per tipo di delitto – Anni 1983-2003 | `VIRTUALDSD` |

#### Giustizia amministrativa

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `74_171_DF_DCAR_PROC_AMM_1` | Procedimenti | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_2` | Consiglio di stato | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_3` | Consiglio di giustizia amministrativa per la Regione siciliana | `DCAR_PROC_AMM` |
| `74_171_DF_DCAR_PROC_AMM_4` | Serie interrotte | `DCAR_PROC_AMM` |
| `74_172_DF_DCAR_DEC_AMM_1` | Decisioni | `DCAR_DEC_AMM` |
| `74_172_DF_DCAR_DEC_AMM_2` | Consiglio di stato - serie interrotte | `DCAR_DEC_AMM` |
| `DF_BULK_PROCEEDING` | Procedimenti e decisioni serie 1980-2008 | `VIRTUALDSD` |

#### Protesti e fallimenti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `76_177_DF_DCAR_PROTESTI_1` | Protesti | `DCAR_PROTESTI` |
| `76_177_DF_DCAR_PROTESTI_2` | Territorio di iscrizione | `DCAR_PROTESTI` |
| `DF_BULK_BANKRUPTCI` | Fallimenti serie interrotte 1990-2007 | `VIRTUALDSD` |
| `DF_BULK_PROTESTSSE` | Protesti serie 1990-2009 | `VIRTUALDSD` |

#### Attività notarile

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `77_47_DF_DCAR_ATT_NOTAR_1` | Atti notarili | `DCAR_ATT_NOTAR` |
| `77_68_DF_DCAR_CONV_ATT_NOT_1` | Convenzioni contenute negli atti notarili | `DCAR_CONV_ATT_NOT` |

### Censimento permanente della popolazione e delle abitazioni (`Z1200CPA`): 116 dataflow

#### Scarica file

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DCSS_BULK_ABITAZIONI` | Abitazioni | `VIRTUALDSD` |
| `DCSS_BULK_CONVIVENZE` | Convivenze anagrafiche | `VIRTUALDSD` |
| `DCSS_BULK_FAMIGLIE` | Famiglie per numero di componenti | `VIRTUALDSD` |
| `DCSS_BULK_FAM_POP` | Numero di famiglie e popolazione residente in famiglia | `VIRTUALDSD` |
| `DCSS_BULK_ISTR_LAV_PEN_2` | Istruzione, lavoro, spostamenti pendolari e cittadinanza | `VIRTUALDSD` |
| `DCSS_BULK_POP_CAMPI_ATTR` | Campi attrezzati, insediamenti tollerati e spontanei | `VIRTUALDSD` |
| `DCSS_BULK_POP_DEMCITMIG` | Caratteristiche demografiche e cittadinanza | `VIRTUALDSD` |
| `DCSS_BULK_SENZA_TETTO` | Senza tetto e senza fissa dimora | `VIRTUALDSD` |

#### Matrice di pendolarismo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_PEND_LAV_2021_1` | Matrice di pendolarismo per lavoro | `VIRTUALDSD` |
| `DF_BULK_PEND_LAV_2021_2` | Matrice di pendolarismo per lavoro - leggimi | `VIRTUALDSD` |
| `DF_BULK_PEND_STU_2021_1` | Matrice di pendolarismo per studio | `VIRTUALDSD` |
| `DF_BULK_PEND_STU_2021_2` | Matrice di pendolarismo per studio - leggimi | `VIRTUALDSD` |

#### Dati per sezione di censimento

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_SUBCOM1991` | Censimento della popolazione e delle abitazioni 1991 | `VIRTUALDSD` |
| `DF_BULK_SUBCOM2001` | Censimento della popolazione e delle abitazioni 2001 | `VIRTUALDSD` |
| `DF_BULK_SUBCOM2011` | Censimento della popolazione e delle abitazioni 2011 | `VIRTUALDSD` |
| `DF_BULK_SUBCOM2021` | Dati comuni capoluogo delle citta' metropolitane_ | `VIRTUALDSD` |
| `DF_BULK_SUBCOM2023` | Dati comuni capoluogo delle città metropolitane | `VIRTUALDSD` |
| `DF_BULK_SUBREG2021` | Dati regionali | `VIRTUALDSD` |
| `DF_BULK_SUBREG2023` | Dati regionali | `VIRTUALDSD` |
| `DF_BULK_SUBREG_CORRIS` | Corrispondenza tra il codice e il nome della Regione | `VIRTUALDSD` |

#### Alloggi e abitazioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_ABITAZIONI_TV_1` | Abitazioni occupate e non occupate - comuni | `DCSS_ABITAZIONI_TV` |
| `DF_DCSS_ABITAZIONI_TV_2` | Abitazioni occupate a titolo di proprietà, affitto, altro titolo - comuni | `DCSS_ABITAZIONI_TV` |
| `DF_DCSS_HCUE_COM_7_COM` | Abitazioni occupate e non occupate per tipo di edificio - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HCUE_COM_8_COM` | Alloggi occupati - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HUDW_1_COM` | Famiglie per titolo di godimento - comuni | `DCSS_HUDW_TV` |
| `DF_DCSS_HUDW_2_PROV` | Abitazioni per epoca di costruzione e stato di occupazione - regioni e province | `DCSS_HUDW_TV` |
| `DF_DCSS_HUDW_3_PROV` | Abitazioni occupate da almeno una persona residente per classi di superficie e numero di occupanti - regioni e province | `DCSS_HUDW_TV` |
| `DF_DCSS_HUDW_4_PROV` | Abitazioni occupate da almeno una persona residente per densità abitativa - regioni e province | `DCSS_HUDW_TV` |
| `DF_DCSS_HUDW_5_PROV` | Abitazioni occupate da almeno una persona residente per tipo di impianto di riscaldamento - regioni e province | `DCSS_HUDW_TV` |
| `DF_DCSS_HUDW_6_COM` | Famiglie per tipo di alloggio - comuni | `DCSS_HUDW_TV` |

#### Benessere equo sostenibile dei territori (BesT) - Censimento Permanente della Popolazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_BEST_PPC_1_GC` | Famiglie per percezione del rischio di criminalità nella zona in cui abitano - province e grandi comuni | `DCSS_BEST_PPC_TV` |
| `DF_DCSS_BEST_PPC_2_GC` | Persone di 14 anni e più per livello di soddisfazione della vita - province e grandi comuni | `DCSS_BEST_PPC_TV` |
| `DF_DCSS_BEST_PPC_3_GC` | Persone di 14 anni e più che hanno parenti su cui contare - province e grandi comuni | `DCSS_BEST_PPC_TV` |
| `DF_DCSS_BEST_PPC_4_GC` | Persone di 14 anni e più che hanno amici su cui contare - province e grandi comuni | `DCSS_BEST_PPC_TV` |
| `DF_DCSS_BEST_PPC_5_GC` | Persone di 14 anni e più che hanno vicini su cui contare - province e grandi comuni | `DCSS_BEST_PPC_TV` |
| `DF_DCSS_BEST_PPC_6_GC` | Persone di 14 anni e più per percezione della sicurezza camminando al buio da soli nella zona in cui abitano - province e grandi comuni | `DCSS_BEST_PPC_TV` |

#### Automobili di proprietà

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_CARS_1` | Automobili di proprietà per cittadinanza del proprietario - comuni | `DCSS_CARS` |
| `DF_DCSS_CARS_2` | Automobili di proprietà per numero di componenti della famiglia - comuni | `DCSS_CARS` |
| `DF_DCSS_CARS_3` | Automobili di proprietà per cittadinanza dei componenti della famiglia - comuni | `DCSS_CARS` |

#### Automobili e posti auto

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_CARS_PARK_1` | Automobili di proprietà per cittadinanza del proprietario - comuni | `DCSS_CARS_PARK` |
| `DF_DCSS_CARS_PARK_2` | Automobili di proprietà per numero di componenti della famiglia - comuni | `DCSS_CARS_PARK` |
| `DF_DCSS_CARS_PARK_3` | Automobili di proprietà per cittadinanza dei componenti della famiglia - comuni | `DCSS_CARS_PARK` |
| `DF_DCSS_CARS_PARK_4` | Famiglie per disponibilità di posto auto privato - province e grandi comuni | `DCSS_CARS_PARK` |
| `DF_DCSS_CARS_PARK_5` | Famiglie che dispongono di posto auto privato per tipo di posto auto - province e grandi comuni | `DCSS_CARS_PARK` |

#### Convivenze anagrafiche

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_CONVIVENZE_TV_1` | Popolazione residente in convivenza per tipo di convivenza, sesso, classi di età e cittadinanza - province e grandi comuni | `DCSS_CONVIVENZE_TV` |
| `DF_DCSS_CONVIVENZE_TV_2` | Popolazione residente in convivenza per tipo di convivenza e sesso - comuni | `DCSS_CONVIVENZE_TV` |
| `DF_DCSS_CONVIVENZE_TV_3` | Convivenze anagrafiche per numero di componenti in convivenza - province e grandi comuni | `DCSS_CONVIVENZE_TV` |
| `DF_DCSS_CONVIVENZE_TV_4` | Convivenze anagrafiche per tipo di convivenza - comuni | `DCSS_CONVIVENZE_TV` |

#### APPROFONDIMENTI - DATI 2021

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_EMPLP_1_COM` | Occupati per sesso e posizione nella professione - comuni | `DCSS_EMPLP_TV` |
| `DF_DCSS_EMPLP_2_COM` | Occupati per sesso e settori di attività economica - comuni | `DCSS_EMPLP_TV` |
| `DF_DCSS_FAMILY_NUCLEI_1_GC` | Nuclei familiari per tipo di nucleo e numero di figli - province e grandi comuni | `DCSS_FAMILY_NUCLEI_TV` |
| `DF_DCSS_FAMILY_NUCLEI_2_GC` | Coppie per tipo di coppia, stato coniugale e presenza di figli - province e grandi comuni | `DCSS_FAMILY_NUCLEI_TV` |
| `DF_DCSS_FAMILY_NUCLEI_3_GC` | Coppie per classe di età del partner 1, del partner 2 e presenza di figli - province e grandi comuni | `DCSS_FAMILY_NUCLEI_TV` |
| `DF_DCSS_FAMILY_NUCLEI_4_GC` | Nuclei familiari monogenitore per tipo di nucleo, sesso e classe di età del genitore - province e grandi comuni | `DCSS_FAMILY_NUCLEI_TV` |
| `DF_DCSS_FORPOP_1_GC` | Popolazione straniera per stato civile - province e grandi comuni | `DCSS_FORPOP_TV` |
| `DF_DCSS_FORPOP_2_GC` | Popolazione straniera per posizione in famiglia o non in famiglia - province e grandi comuni | `DCSS_FORPOP_TV` |
| `DF_DCSS_FORPOP_3_GC` | Popolazione straniera per posizione nel nucleo - province e grandi comuni | `DCSS_FORPOP_TV` |
| `DF_DCSS_FPHH_FNCL_1_GC` | Popolazione straniera residente in famiglia per sesso, classe di età e tipologia della famiglia - province e grandi comuni | `DCSS_FPHH_FNCL_TV` |
| `DF_DCSS_FPHH_FNCL_2_GC` | Famiglie con almeno uno straniero residente per tipologia di famiglia - province e grandi comuni | `DCSS_FPHH_FNCL_TV` |
| `DF_DCSS_FPHH_FNCL_3_GC` | Nuclei familiari con almeno uno straniero residente per tipologia di nucleo e area geografica di cittadinanza della persona di riferimento - province e grandi comuni | `DCSS_FPHH_FNCL_TV` |
| `DF_DCSS_HCUE_COM_1_COM` | Popolazione per stato civile - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HCUE_COM_2_COM` | Popolazione per posizione in famiglia o non in famiglia - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HCUE_COM_4_COM` | Famiglie per tipo di famiglia - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HCUE_COM_5_COM` | Nuclei familiari per tipo di nucleo familiare - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_HCUE_COM_6_COM` | Nuclei familiari per numero di componenti - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_POPHH_PHH_1_GC` | Popolazione residente in famiglia per sesso, classe di età, e posizione nella famiglia - province e grandi comuni | `DCSS_POPHH_PHH_TV` |
| `DF_DCSS_POPHH_PHH_2_COM` | Popolazione residente in famiglia per tipologia della famiglia - comuni | `DCSS_POPHH_PHH_TV` |
| `DF_DCSS_POPHH_PHH_3_GC` | Popolazione residente in famiglia per numero di componenti e tpologia della famiglia - province e grandi comuni | `DCSS_POPHH_PHH_TV` |
| `DF_DCSS_POPHH_PHH_4_COM` | Famiglie per tipologia della famiglia - comuni | `DCSS_POPHH_PHH_TV` |
| `DF_DCSS_POPHH_PHH_5_GC` | Famiglie per numero di componenti e tipologia della famiglia - province e grandi comuni | `DCSS_POPHH_PHH_TV` |
| `DF_DCSS_POPRESABR_1_GC` | Popolazione che è stata residente all'estero per classi di età, anno di arrivo e luogo di dimora abituale 1 anno prima rispetto alla dimora attuale - province e grandi comuni | `DCSS_POPRESABR_TV` |
| `DF_DCSS_POPRESABR_2_GC` | Popolazione che è stata residente all'estero per anno di arrivo e luogo di nascita - province e grandi comuni | `DCSS_POPRESABR_TV` |
| `DF_DCSS_POPRESABR_3_GC` | Popolazione che è stata residente all'estero per anno di arrivo e area geografica di cittadinanza - province e grandi comuni | `DCSS_POPRESABR_TV` |
| `DF_DCSS_POPRESABR_4_REGIO` | Popolazione che è stata residente all'estero per anno di arrivo, luogo di nascita e area geografica di cittadinanza - regioni | `DCSS_POPRESABR_TV` |
| `DF_DCSS_RESPOP_PL1Y_1_GC` | Popolazione residente per classe di età e luogo di dimora abituale 1 anno prima rispetto alla dimora attuale - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |
| `DF_DCSS_RESPOP_PL1Y_2_GC` | Popolazione residente per cittadinanza e luogo di dimora abituale 1 anno prima rispetto alla dimora attuale - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |
| `DF_DCSS_RESPOP_PL1Y_3_GC` | Popolazione residente per classe di età e luogo di dimora abituale 1 anno prima - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |
| `DF_DCSS_RESPOP_PL1Y_4_GC` | Popolazione residente per cittadinanza e luogo di dimora abituale 1 anno prima - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |
| `DF_DCSS_RESPOP_PL1Y_5_GC` | Popolazione residente per grado di istruzione e luogo di dimora abituale 1 anno prima rispetto alla dimora attuale - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |
| `DF_DCSS_RESPOP_PL1Y_6_GC` | Popolazione residente per condizione professionale e luogo di dimora abituale 1 anno prima rispetto alla dimora attuale - province e grandi comuni | `DCSS_RESPOP_PL1Y_TV` |

#### Famiglie

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_FAMIGLIE_TV_1` | Famiglie per numero di componenti - comuni | `DCSS_FAMIGLIE_TV` |
| `DF_DCSS_FAMIGLIE_TV_2` | Famiglie con almeno uno straniero residente - comuni | `DCSS_FAMIGLIE_TV` |
| `DF_DCSS_FAMIGLIE_TV_3` | Famiglie con tutti i componenti stranieri - comuni | `DCSS_FAMIGLIE_TV` |
| `DF_DCSS_FAM_POP_TV_1` | Numero di famiglie e popolazione residente in famiglia - comuni | `DCSS_FAM_POP_TV` |
| `DF_DCSS_FAM_POP_TV_2` | Numero medio di componenti per famiglia - comuni | `DCSS_FAM_POP_TV` |

#### Popolazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_HCUE_COM_3_COM` | Popolazione per paese di nascita - comuni | `DCSS_HCUE_COM_TV` |
| `DF_DCSS_ISTR_LAV_PEN_2_TV_1` | Popolazione residente di 9 anni e più per grado di istruzione ed età - comuni | `DCSS_ISTR_LAV_PEN_2_TV` |
| `DF_DCSS_ISTR_LAV_PEN_2_TV_2` | Popolazione residente di 9 anni e più per grado di istruzione e cittadinanza - comuni | `DCSS_ISTR_LAV_PEN_2_TV` |
| `DF_DCSS_ISTR_LAV_PEN_2_TV_3` | Popolazione residente di 15 anni e più per condizione professionale ed età - comuni | `DCSS_ISTR_LAV_PEN_2_TV` |
| `DF_DCSS_ISTR_LAV_PEN_2_TV_4` | Popolazione residente di 15 anni e più per condizione professionale e cittadinanza - comuni | `DCSS_ISTR_LAV_PEN_2_TV` |
| `DF_DCSS_ISTR_LAV_PEN_2_TV_5` | Popolazione residente che si sposta giornalmente per studio o lavoro - comuni | `DCSS_ISTR_LAV_PEN_2_TV` |
| `DF_DCSS_LCAS_FRISC_1` | Occupati per utilizzo di lavoro da casa e sesso - province e grandi comuni | `DCSS_LCAS_FRISC` |
| `DF_DCSS_LCAS_FRISC_2` | Occupati per utilizzo di lavoro da casa e classi di età - province e grandi comuni | `DCSS_LCAS_FRISC` |
| `DF_DCSS_LCAS_FRISC_3` | Popolazione residente di 14 anni e più per frequenza di un corso di formazione/aggiornamento professionale e sesso - province e grandi comuni | `DCSS_LCAS_FRISC` |
| `DF_DCSS_LCAS_FRISC_4` | Popolazione residente fino a 8 anni per frequenza di asilo nido/scuola dell'infanzia/scuola primaria e sesso - province e grandi comuni | `DCSS_LCAS_FRISC` |
| `DF_DCSS_LCAS_FRISC_5` | Popolazione residente di 9 anni e più per iscrizione a un corso regolare di studi - province e grandi comuni | `DCSS_LCAS_FRISC` |
| `DF_DCSS_POPRES_SERIES_TV_1` | Popolazione residente - Serie storica | `DCSS_POP_DEMCITMIG_TV` |
| `DF_DCSS_POP_DEMCITMIG_SETA_1` | Popolazione residente per singole età, sesso e cittadinanza - comuni | `DCSS_POP_DEMCITMIG_SETA_TV` |
| `DF_DCSS_POP_DEMCITMIG_TV_1` | Popolazione residente per classi di età (quinquennali) e sesso - comuni | `DCSS_POP_DEMCITMIG_TV` |
| `DF_DCSS_POP_DEMCITMIG_TV_2` | Popolazione residente per classi di età (decennali), sesso e cittadinanza - comuni | `DCSS_POP_DEMCITMIG_TV` |
| `DF_DCSS_POP_DEMCITMIG_TV_3` | Popolazione straniera residente per area geografica e paesi di cittadinanza - comuni | `DCSS_POP_DEMCITMIG_TV` |
| `DF_DCSS_POP_DEMCITMIG_TV_4` | Popolazione straniera residente per principali paesi di cittadinanza - comuni con più di 20.000 ab. | `DCSS_POP_DEMCITMIG_TV` |
| `DF_DCSS_POP_DEMCITMIG_TV_5` | Indicatori demografici - comuni | `DCSS_POP_DEMCITMIG_TV` |

#### Esperienza migratoria

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_MIGR_BACKG_PAR_TV_10_COM` | Popolazione straniera nata in italia e all'estero per grado di istruzione, cittadinanza e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_1_COM` | Popolazione italiana dalla nascita, italiana per acquisizione e straniera/apolide per luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_2_COM` | Popolazione italiana nata in Italia per luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_3_COM` | Popolazione italiana nata all'estero (immigrata) per luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_4_COM` | Popolazione italiana per acquisizione nata in Italia per cittadinanza precedente e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_5_COM` | Popolazione italiana per acquisizione nata all'estero (immigrata) per cittadinanza precedente e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_6_COM` | Popolazione straniera nata in Italia per cittadinanza e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_7_COM` | Popolazione straniera nata all'estero (immigrata) per cittadinanza e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_8_COM` | Popolazione italiana nata in Italia e all'estero per grado di istruzione e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |
| `DF_DCSS_MIGR_BACKG_PAR_TV_9_COM` | Popolazione italiana per acquisizione nata in Italia e all'estero per grado di istruzione, cittadinanza precedente e luogo di nascita dei genitori - comuni | `DCSS_MIGR_BACKG_PAR_TV` |

#### Campi attrezzati, insediamenti tollerati e spontanei

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_POP_CAMPI_ATTR_TV_1` | Popolazione che vive nei campi attrezzati, negli insediamenti tollerati e spontanei - comuni | `DCSS_POP_CAMPI_ATTR_TV` |

#### Popolazione legale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_POP_LEGALE_TV` | Popolazione legale pubblicata nella GU Serie Generale n.53 del 03-03-2023 - Suppl. Ordinario n.10 | `DCSS_POP_LEGALE_TV` |

#### Senza tetto e senza fissa dimora

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCSS_SENZA_TETTO_TV_1` | Persone senza tetto e senza fissa dimora - comuni | `DCSS_SENZA_TETTO_TV` |

### Agricoltura (`Z1000AGR`): 104 dataflow

#### Coltivazioni e allevamenti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_1015_DF_DCSP_COLTIVAZIONI_1` | Superfici e produzione - dati in complesso | `DCSP_COLTIVAZIONI` |
| `101_1015_DF_DCSP_COLTIVAZIONI_10` | Intenzioni di semina | `DCSP_COLTIVAZIONI` |
| `101_1015_DF_DCSP_COLTIVAZIONI_2` | Superfici e produzione - dati in complesso - prov | `DCSP_COLTIVAZIONI` |
| `101_1033_DF_DASH_DCSP_MACELLAZIONI_1` | Carni - dati mensili | `DCSP_MACELLAZIONI` |
| `101_1033_DF_DCSP_MACELLAZIONI_1` | Carni rosse - dati mensili | `DCSP_MACELLAZIONI` |
| `101_1033_DF_DCSP_MACELLAZIONI_2` | Carni bianche - dati mensili | `DCSP_MACELLAZIONI` |
| `101_1033_DF_DCSP_MACELLAZIONI_3` | Carni rosse - dati annuali | `DCSP_MACELLAZIONI` |
| `101_1033_DF_DCSP_MACELLAZIONI_4` | Carni bianche - dati annuali | `DCSP_MACELLAZIONI` |
| `101_959_DF_DCSP_LATTE_1` | Prodotti - dati mensili | `DCSP_LATTE` |
| `101_959_DF_DCSP_LATTE_2` | Prodotti per tipo di unità produttiva | `DCSP_LATTE` |
| `101_959_DF_DCSP_LATTE_3` | Quantità di materie prime fresche importate | `DCSP_LATTE` |
| `101_959_DF_DCSP_LATTE_4` | Prodotti e stabilimenti per classi di tonnellate di prodotto | `DCSP_LATTE` |
| `101_959_DF_DCSP_LATTE_5` | Stabilimenti per unità produttive - reg | `DCSP_LATTE` |
| `101_959_DF_DCSP_LATTE_6` | Prodotti - reg | `DCSP_LATTE` |
| `101_961_DF_DCSP_CONSISTENZE_1` | Consistenze al 1° dicembre - reg | `DCSP_CONSISTENZE` |
| `101_961_DF_DCSP_CONSISTENZE_2` | Consistenze al 1° giugno | `DCSP_CONSISTENZE` |
| `DF_BULK_FLOWERSBRO` | Fiori serie interrotte 2002-2007 | `VIRTUALDSD` |
| `DF_BULK_PERMANENTC` | Coltivazioni legnose agrarie serie interrotte 2002-2017 | `VIRTUALDSD` |
| `DF_BULK_SURVEYCALE` | Calendario della rilevazione (Estimative) | `VIRTUALDSD` |

#### Prodotti di qualità e agriturismo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_1030_DF_DCSP_DOPIGP_1` | Operatori per settore | `DCSP_DOPIGP` |
| `101_1030_DF_DCSP_DOPIGP_2` | Operatori per prodotto | `DCSP_DOPIGP` |
| `101_1030_DF_DCSP_DOPIGP_3` | Dinamica degli operatori | `DCSP_DOPIGP` |
| `101_1030_DF_DCSP_DOPIGP_4` | Prodotti DOP, IGP e STG attivi | `DCSP_DOPIGP` |
| `101_1030_DF_DCSP_DOPIGP_5` | Processo di lavorazione per zona altimetrica | `DCSP_DOPIGP` |
| `101_1030_DF_DCSP_DOPIGP_6` | Processo di lavorazione per sesso del conduttore | `DCSP_DOPIGP` |
| `101_1039_DF_DCSP_AGRITURISMO_COM_1` | Agriturismo - comuni | `DCSP_AGRITURISMO_COM` |
| `101_1077_DF_DCSP_DOPIGP_COM_1` | Prodotti di qualità DOP/IGP e STG: operatori - dati comunali | `DCSP_DOPIGP_COM` |
| `101_965_DF_DCSP_AGRITURISMO_1` | Aziende autorizzate - prov | `DCSP_AGRITURISMO` |
| `101_965_DF_DCSP_AGRITURISMO_2` | Servizi agrituristici | `DCSP_AGRITURISMO` |
| `101_965_DF_DCSP_AGRITURISMO_3` | Zona altimetrica e sesso del conduttore - prov | `DCSP_AGRITURISMO` |
| `101_965_DF_DCSP_AGRITURISMO_4` | Durata dell'autorizzazione - prov | `DCSP_AGRITURISMO` |
| `101_965_DF_DCSP_AGRITURISMO_5` | Dinamica autorizzazioni - prov | `DCSP_AGRITURISMO` |

#### Prezzi agricoli e import export di bestiame

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_12_DF_DCSP_PREZZIAGR_1` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_10` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_11` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_12` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2020) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_2` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_3` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_4` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2015) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_5` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_6` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, mensile (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_7` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, media annua (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_8` | Indice dei prezzi alla produzione dei prodotti venduti dagli agricoltori, media annua (base 2010) | `DCSP_PREZZIAGR` |
| `101_12_DF_DCSP_PREZZIAGR_9` | Indice dei prezzi dei prodotti acquistati dagli agricoltori, mensile (base 2020) | `DCSP_PREZZIAGR` |
| `101_962_DF_DCSP_LIVESTIMPEXP_1` | Animali vivi - dati mensili | `DCSP_LIVESTIMPEXP` |
| `101_962_DF_DCSP_LIVESTIMPEXP_2` | Animali vivi - dati annuali | `DCSP_LIVESTIMPEXP` |
| `101_962_DF_DCSP_LIVESTIMPEXP_3` | Carni - dati mensili | `DCSP_LIVESTIMPEXP` |
| `101_962_DF_DCSP_LIVESTIMPEXP_4` | Carni - dati annuali | `DCSP_LIVESTIMPEXP` |
| `DF_BULK_PREVIOUSBA` | Basi precedenti | `VIRTUALDSD` |
| `TEST_LINKED_DF_DCSP_PREZZIAGR_1` | TEST_LINKED_DF_DCSP_PREZZIAGR_1 | `VIRTUALDSD` |

#### Risultati economici e struttura delle aziende agricole

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_148_DF_DCSP_RICAREA_1` | Risultati economici delle aziende agricole - Principali dati | `DCSP_RICAREA` |
| `101_148_DF_DCSP_RICAREA_2` | Valori economici medi per azienda per classe di ULA | `DCSP_RICAREA` |
| `101_148_DF_DCSP_RICAREA_3` | Valori economici medi per azienda per classe di fatturato | `DCSP_RICAREA` |
| `101_148_DF_DCSP_RICAREA_4` | Valori economici medi per azienda per forma giuridica | `DCSP_RICAREA` |
| `101_148_DF_DCSP_RICAREA_5` | Idicatori di performance per settore | `DCSP_RICAREA` |
| `102_974_DF_DCSP_SPA_1` | Aziende e superfici per titolo di possesso | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_10` | Aziende con energia rinnovabile | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_11` | Aziende e mezzi meccanici | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_12` | Aziende per forma giuridica | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_13` | Aziende per titolo di studio del conduttore | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_14` | Persone e giornate di lavoro per tipo di manodopera | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_2` | Aziende e superfici per classe di superficie | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_3` | Aziende e superfici per forma di conduzione | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_4` | Aziende a superficie irrigabile ed irrigata | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_5` | Aziende e superfici per coltivazione biologiche | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_6` | Aziende e superfici | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_7` | Aziende e superfici per coltivazione | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_8` | Aziende e consistenze degli allevamenti | `DCSP_SPA` |
| `102_974_DF_DCSP_SPA_9` | Aziende con attività connesse | `DCSP_SPA` |
| `DF_BULK_FARMSTRUCT` | Struttura delle aziende agricole serie interrotte 2003-2007 | `VIRTUALDSD` |
| `DF_DCAT_CENSAGRIC2020_AGE_GAIN_SPA2023_1` | Aziende con attività connesse | `DCAT_CENSAGRIC2020_AGE_GAIN` |
| `DF_DCAT_CENSAGRIC2020_AGE_INV_SPA2023_1` | Aziende con investimenti | `DCAT_CENSAGRIC2020_AGE_INV` |
| `DF_DCAT_CENSAGRIC2020_CATTLE_SPA2023_1` | Aziende e capi per tipo di allevamento | `DCAT_CENSAGRIC2020_CATTLE` |
| `DF_DCAT_CENSAGRIC2020_CROPS_SPA2023_1` | Aziende con superficie agricola utilizzata per tipo di coltivazione | `DCAT_CENSAGRIC2020_CROPS` |
| `DF_DCAT_CENSAGRIC2020_IRRCROPS_SPA2023_1` | Aziende e superfici irrigate per tipo di coltivazione | `DCAT_CENSAGRIC2020_IRRCROPS` |
| `DF_DCAT_CENSAGRIC2020_IRRSIS_SPA2023` | Aziende e superfici irrigate per sistema di irrigazione | `DCAT_CENSAGRIC2020_IRRSIS` |
| `DF_DCAT_CENSAGRIC2020_IRRSOU_SPA2023_1` | Aziende e superfici irrigate per fonte di approvvigionamento | `DCAT_CENSAGRIC2020_IRRSOU` |
| `DF_DCAT_CENSAGRIC2020_LABCAT_SPA2023_1` | Aziende e giornate di lavoro per sesso e categoria di manodopera | `DCAT_CENSAGRIC2020_LABCAT` |
| `DF_DCAT_CENSAGRIC2020_LEGOWN_SPA2023_1` | Aziende e superfici per forma giuridica e titolo di possesso | `DCAT_CENSAGRIC2020_LEGOWN` |
| `DF_DCAT_CENSAGRIC2020_QUAL_SPA2023_1` | Numero e giornate di lavoro del capo azienda per titolo di studio, categoria di manodopera del capo azienda, sesso, età del capo azienda | `DCAT_CENSAGRIC2020_QUAL` |
| `DF_DCAT_CENSAGRIC2020_SAUAZONE_SPA2023_1` | Aziende per classi di superfici (SAU) | `DCAT_CENSAGRIC2020_SAU_AZONE` |
| `DF_DCAT_CENSAGRIC2020_SAU_SELF_SPA2023_1` | Aziende per quota di autoconsumo e classe di superficie | `DCAT_CENSAGRIC2020_SAU_SELF` |
| `DF_DCAT_CENSAGRIC2020_SAU_SUBC_SPA2023_1` | Aziende con contoterzismo e classe di superfice | `DCAT_CENSAGRIC2020_SAU_SUBC` |
| `DF_DCAT_CENSAGRIC2020_SAU_TURN_1` | Aziende per fonte di ricavo e classe di superficie | `DCAT_CENSAGRIC2020_SAU_TURN` |
| `DF_DCAT_CENSAGRIC2020_SURF_SPA2023_1` | Aziende agricole e superfici | `DCAT_CENSAGRIC2020_SURF` |
| `DF_DCAT_CENSAGRIC2020_SURF_SPA2023_2` | Aziende e superfici irrigabili, irrigate, consulenza irrigua | `DCAT_CENSAGRIC2020_SURF` |
| `DF_DCAT_CENSAGRIC2020_TRAI_SPA2023` | Capi azienda con corsi di formazione, per sesso ed età | `DCAT_CENSAGRIC2020_TRAI` |

#### Mezzi di produzione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `101_22_DF_DCSP_FITOSANITARI_1` | Prodotti distribuiti - prov. | `DCSP_FITOSANITARI` |
| `101_22_DF_DCSP_FITOSANITARI_2` | Principi attivi contenuti - prov. | `DCSP_FITOSANITARI` |
| `101_22_DF_DCSP_FITOSANITARI_3` | Utilizzo per tipo di coltura - Principali dati | `DCSP_FITOSANITARI` |
| `101_22_DF_DCSP_FITOSANITARI_4` | Utilizzo - dettaglio di principio attivo | `DCSP_FITOSANITARI` |
| `101_22_DF_DCSP_FITOSANITARI_5` | Classe di trattamenti effettuati | `DCSP_FITOSANITARI` |
| `104_466_DF_DCSP_FERTILIZZANTI_1` | Fertilizzanti distribuiti per stato liquido o solido - reg. | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_2` | Fertilizzanti distribuiti per uso in agricoltura biologica - reg. | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_3` | Fertilizzanti distribuiti per area di produzione - reg. | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_4` | Fertilizzanti distribuiti - prov. | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_5` | Elementi nutritivi contenuti - prov. | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_6` | Elementi nutritivi contenuti per tipo di fertilizzante | `DCSP_FERTILIZZANTI` |
| `104_466_DF_DCSP_FERTILIZZANTI_7` | Elementi nutritivi contenuti per ettaro di superficie concimabile - reg. | `DCSP_FERTILIZZANTI` |
| `DF_BULK_ANIMALFEED` | Mangimi serie interrotte 2003-2014 | `VIRTUALDSD` |
| `DF_BULK_SEEDSBROKE` | Sementi serie interrotte 2003-2010 | `VIRTUALDSD` |

#### Foreste, caccia, pesca

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_FISHERYBRO` | Pesca serie interrotte 2001-2019 | `VIRTUALDSD` |
| `DF_BULK_FORESTRYBR` | Foreste o silvicoltura serie interrotte 2001-2015 | `VIRTUALDSD` |
| `DF_BULK_HUNTINGBRO` | Caccia serie interrotte 2001-2008 | `VIRTUALDSD` |

### Ambiente ed energia (`Z0920ENV`): 89 dataflow

#### Acqua

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `12_323_DF_DCCV_IMPDEP_1` | Impianti di depurazione delle acque reflue urbane - reg. | `DCCV_IMPDEP` |
| `12_323_DF_DCCV_IMPDEP_2` | Impianti di depurazione delle acque reflue urbane - ato | `DCCV_IMPDEP` |
| `12_340_DF_DCCV_PRELACQ_1` | Prelievo di acqua per uso potabile | `DCCV_PRELACQ` |
| `12_60_DF_DCCV_CONSACQUA_1` | Distribuzione di acqua potabile - reg. | `DCCV_CONSACQUA` |
| `12_60_DF_DCCV_CONSACQUA_2` | Distribuzione di acqua potabile | `DCCV_CONSACQUA` |
| `12_60_DF_DCCV_CONSACQUA_3` | Distribuzione di acqua potabile - Distretto idrografico | `DCCV_CONSACQUA` |

#### Ambiente urbano

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `14_121_DF_DCCV_TRASPUB_1` | Trasporto pubblico | `DCCV_TRASPUB` |
| `14_122_DF_DCCV_VERDURB_1` | Verde urbano - dati fino al 2009 | `DCCV_VERDURB` |
| `14_166_DF_DCCV_INTBONRUM_1` | Interventi di bonifica del rumore | `DCCV_INTBONRUM` |
| `14_167_DF_DCCV_MONINQACS_1` | Inquinamento acustico | `DCCV_MONINQACS` |
| `609_1_DF_DCCV_URBANENV_1` | Acqua - consumo (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_10` | Energia - teleriscaldamento (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_11` | Mobilità urbana - mobilità sostenibile (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_12` | Mobilità urbana - parco veicolare (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_13` | Mobilità urbana - trasporto pubblico locale (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_14` | Rifiuti urbani - produzione (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_15` | Raccolta differenziata - frazioni merceologiche (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_16` | Rumore - attività di misura (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_17` | Rumore - attività temporanee (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_18` | Verde urbano - densità (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_19` | Verde urbano - disponibilità (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_2` | Acqua - razionamento (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_20` | Verde urbano - tipologia di verde (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_21` | Verde urbano - forestazione (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_22` | Rifiuti urbani - servizio di raccolta (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_3` | Qualità dell'aria - monitoraggio inquinanti (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_4` | Qualità dell'aria - valori di concentrazione e numero di superamenti (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_5` | Eco management - illuminazione pubblica stradale (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_6` | Eco management - livello di digitalizzazione (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_7` | Energia - consumi energetici domestici e non domestici (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_8` | Energia - fonti rinnovabili (comuni capoluogo) | `DCCV_URBANENV` |
| `609_1_DF_DCCV_URBANENV_9` | Energia - rete di ricarica per auto elettriche (comuni capoluogo) | `DCCV_URBANENV` |
| `610_119_DF_DCCV_TRASPRIV_1` | Trasporto privato | `DCCV_TRASPRIV` |

#### Energia

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `18_157_DF_DCCV_BILENERG_1` | Usi finali | `DCCV_BILENERG` |
| `18_157_DF_DCCV_BILENERG_2` | Consumo interno lordo | `DCCV_BILENERG` |
| `18_635_DF_DCCV_CENERG_1` | Spesa per tipo di fonte | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_10` | Legna e pellets - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_11` | Legna - tipo e canale approvvigionamento - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_12` | Lampadine - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_13` | Elettrodomestici - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_2` | Impianto riscaldamento - disponibilità, tipo e fonte - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_3` | Impianto riscaldamento - tipo per fonte e frequenza d'uso | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_4` | Impianto riscaldamento - frequenza d'uso - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_5` | Impianto riscaldamento - ore di accensione - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_6` | Impianto condizionamento - disponibilità, tipo e frequenza d'uso - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_7` | Impianto condizionamento - ore di accensione - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_8` | Riscaldamento acqua - disponibilità, tipo di impianto e fonte - reg. | `DCCV_CENERG` |
| `18_635_DF_DCCV_CENERG_9` | Riscaldamento acqua - tipo di impianto e fonte di alimentazione | `DCCV_CENERG` |

#### Conti ambientali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `71_1028_DF_DCCN_EGSS1_1` | Produzione, valore aggiunto, esportazioni | `DCCN_EGSS1` |
| `71_1028_DF_DCCN_EGSS1_2` | Investimenti per la mitigazione dei cambiamenti climatici | `DCCN_EGSS1` |
| `71_1028_DF_DCCN_EGSS1_3` | Occupazione (unità di lavoro) | `DCCN_EGSS1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_1` | Spesa nazionale | `DCCN_SPESAPROTAMB1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_2` | Aggregati economici per settore istituzionale | `DCCN_SPESAPROTAMB1` |
| `71_953_DF_DCCN_SPESAPROTAMB1_3` | Investimenti e produzione ausiliaria delle società come produttori ausiliari per attività economica | `DCCN_SPESAPROTAMB1` |
| `72_1028_DF_DCCN_ESST_1` | Contributi e altri trasferimenti a fini ambientali - per settore istituzionale erogante e ricevente e per finalità ambientale | `DCCN_ESST` |
| `72_1028_DF_DCCN_ESST_2` | Contributi e altri trasferimenti a fini ambientali erogati da Amministrazioni pubbliche a Società - per attività economica e finalità ambientale | `DCCN_ESST` |
| `97_1027_DF_DCCN_PEFA_1` | Risorse e impieghi: schema di sintesi | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_2` | Risorse per attività e tipo di flusso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_3` | Impieghi per attività e tipo di flusso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_4` | Impieghi rilevanti per le emissioni atmosferiche (impieghi da combustione) | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_5B` | Vettori di indicatori chiave sui flussi di energia | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_6` | Tavola di raccordo: consumo di energia | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_7` | Impieghi dei flussi di energia per tipo di uso | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_8` | Intensità energetica | `DCCN_PEFA` |
| `97_1027_DF_DCCN_PEFA_9` | Intensità di emissione dei consumi energetici | `DCCN_PEFA` |
| `97_1028_DF_DCCN_EGSS_1` | Produzione, valore aggiunto, esportazioni | `DCCN_EGSS` |
| `97_1028_DF_DCCN_EGSS_2` | Occupazione (unità di lavoro) | `DCCN_EGSS` |
| `97_187_DF_DCCN_CONTIEMATMREV2_1` | Attività produttive | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_2` | Famiglie | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_3` | Raccordo tra totale NAMEA e totale UNFCCC/CLRTAP | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_4` | Intensità della produzione e del valore aggiunto | `DCCN_CONTIEMATMREV2` |
| `97_187_DF_DCCN_CONTIEMATMREV2_5` | Intensità della occupazione | `DCCN_CONTIEMATMREV2` |
| `97_26_DF_DCCN_IMPAMB1_1` | Categoria di imposta | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_2` | Unità che corrisponde l'imposta | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_3` | Gettito corrisposto dalle attività economiche | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_4` | Classe CEPA | `DCCN_IMPAMB1` |
| `97_26_DF_DCCN_IMPAMB1_5` | Destinazione del gettito | `DCCN_IMPAMB1` |
| `97_334_DF_DCCN_FLUMAT_1` | Indicatori aggregati nazionali | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_2` | Estrazione interna di materiali utilizzati | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_3` | Scambi con il resto del mondo | `DCCN_FLUMAT` |
| `97_334_DF_DCCN_FLUMAT_4` | Indicatori aggregati regionali | `DCCN_FLUMAT` |
| `97_953_DF_DCCN_SPESAPROTAMB_1` | Spesa nazionale | `DCCN_SPESAPROTAMB` |
| `97_953_DF_DCCN_SPESAPROTAMB_2` | Aggregati economici per settore istituzionale | `DCCN_SPESAPROTAMB` |
| `97_953_DF_DCCN_SPESAPROTAMB_3` | Investimenti, consumi intermedi e produzione ausiliaria delle società come produttori ausiliari per attività economica | `DCCN_SPESAPROTAMB` |

#### Cave e miniere

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `9_951_DF_DCCV_CAVE_MIN_1` | Siti estrattivi | `DCCV_CAVE_MIN` |
| `9_951_DF_DCCV_CAVE_MIN_2` | Risorse minerali non energetiche estratte (in unità di peso) | `DCCV_CAVE_MIN` |
| `9_951_DF_DCCV_CAVE_MIN_3` | Risorse minerali non energetiche estratte (in unità di volume) | `DCCV_CAVE_MIN` |
| `9_951_DF_DCCV_CAVE_MIN_4` | Acque minerali naturali estratte a fini di produzione (in unità di peso e volume) | `DCCV_CAVE_MIN` |
| `9_951_DF_DCCV_CAVE_MIN_5` | Indicatore Intesità di Estrazione (in unità di peso e volume) | `DCCV_CAVE_MIN` |

### Servizi (`Z0700SER`): 86 dataflow

#### Servizi bancari - dati comunali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_1035_DF_DCAT_SERVBANC_COM_1` | Servizi bancari - dati comunali | `DCAT_SERVBANC_COM` |

#### Trasporto ferroviario

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_1057_DF_DCSC_TRAFERR_1` | Trasporto ferroviario - Principali dati | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_2` | Passeggeri e percorrenza media per tipo di destinazione | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_3` | Merci trasportate per gruppo merceologico (NST/2007) | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_4` | Merci trasportate per paese di destinazione | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_5` | Merci trasportate per paese di origine | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_6` | Trasporto intermodale | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_7` | Merci pericolose | `DCSC_TRAFERR` |
| `117_1057_DF_DCSC_TRAFERR_8` | Incidenti ferroviari | `DCSC_TRAFERR` |

#### Fiducia delle imprese servizi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_262_DF_DCSC_FIDIMPRSERV_1` | Clima e saldi (Ateco macrosettori) - mensili grezzi e destagionalizzati | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_10` | Saldi e frequenze (Ateco 2 cifre) - mensili grezzi | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_11` | Saldi e frequenze (ostacoli e capacità) - trimestrali grezzi | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_2` | Clima, saldi e frequenze - mensili grezzi e destagionalizzati - rip | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_3` | Saldi e frequenze (Ateco 2 cifre) - mensili grezzi | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_4` | Saldi e frequenze (ostacoli e capacità) - trimestrali grezzi | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_5` | Clima e saldi mensili destagionalizzati per Ateco2007 - livello nazionale e ripartizionale | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_6` | Clima, saldi e frequenze mensili grezzi per Ateco 2007 - livello nazionale e ripartizionale | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_7` | Saldi e frequenze modulo trimestrale ostacoli e capacità grezzi | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_8` | Clima e saldi (Ateco macrosettori) - mensili grezzi e destagionalizzati | `DCSC_FIDIMPRSERV` |
| `117_262_DF_DCSC_FIDIMPRSERV_9` | Clima, saldi e frequenze - mensili grezzi e destagionalizzati - rip | `DCSC_FIDIMPRSERV` |

#### Fiducia delle imprese del commercio

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `117_266_DF_DCSC_FIDCOMM_1` | Clima e saldi per forma di vendita - mensili destagionalizzati | `DCSC_FIDCOMM` |
| `117_266_DF_DCSC_FIDCOMM_2` | Clima, saldi e frequenze per Ateco 2007 e forma di vendita - mensili grezzi | `DCSC_FIDCOMM` |
| `117_266_DF_DCSC_FIDCOMM_3` | Clima e saldi mensili destagionalizzati per forma di vendita | `DCSC_FIDCOMM` |
| `117_266_DF_DCSC_FIDCOMM_4` | Clima, saldi e frequenze mensili grezzi per Ateco e forma di vendita | `DCSC_FIDCOMM` |
| `117_266_DF_DCSC_FIDCOMM_5` | Clima e saldi per forma di vendita - mensili destagionalizzati | `DCSC_FIDCOMM` |
| `117_266_DF_DCSC_FIDCOMM_6` | Clima, saldi e frequenze per Ateco 2007 e forma di vendita - mensili grezzi | `DCSC_FIDCOMM` |

#### Indice del fatturato dei servizi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `119_367_DF_DCSC_FATTSERVIZ_1_1` | Indice del fatturato dei servizi - Trimestrali (base 2015) | `DCSC_FATTSERVIZ_1` |
| `119_367_DF_DCSC_FATTSERVIZ_1_2` | Trimestrali (base 2010) | `DCSC_FATTSERVIZ_1` |
| `119_367_DF_DCSC_FATTSERVIZ_1_3` | Trimestrali (base 2005) | `DCSC_FATTSERVIZ_1` |
| `119_367_DF_DCSC_FATTSERVIZ_1_4` | Indice del fatturato dei servizi - Mensili (base 2021=100) | `DCSC_FATTSERVIZ_1` |

#### Indice delle vendite del commercio al dettaglio

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `120_337_DF_DCSC_COMMDET_1_1` | Valore delle vendite per settore merceologico e classe di addetti -mensili (base 2015) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_10` | Valore delle vendite per settore merceologico e forma distributiva - dati mensili (base 2005) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_11` | Valore delle vendite per settore merceologico, gruppi di prodotti e classe di addetti - dati mensili (base 2005) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_12` | Valore delle vendite per settore merceologico e classe di addetti - mensili (base 2021) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_13` | Valore delle vendite per settore merceologico e forma distributiva - mensili (base 2021) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_14` | Valore delle vendite per settore merceologico e gruppi di prodotti - mensili grezzi (base 2021) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_15` | Volume delle vendite per settore merceologico - mensili (base 2021) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_2` | Valore delle vendite per settore merceologico e forma distributiva - mensili (base 2015) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_3` | Valore delle vendite per settore merceologico e gruppi di prodotti - mensili grezzi (base 2015) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_4` | Volume delle vendite per settore merceologico - mensili (base 2015) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_5` | Valore delle vendite per forma distributiva e classe di addetti - dati mensili (base 2010) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_6` | Valore delle vendite per settore merceologico e forma distributiva - dati mensili (base 2010) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_7` | Valore delle vendite per settore merceologico, gruppi di prodotti e classe di addetti - dati mensili (base 2010) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_8` | Volume delle vendite per settore merceologico - dati mensili (base 2010) | `DCSC_COMMDET_1` |
| `120_337_DF_DCSC_COMMDET_1_9` | Valore delle vendite per forma distributiva e classe di addetti - dati mensili (base 2005) | `DCSC_COMMDET_1` |

#### Trasporto merci su strada

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `121_329_DF_DCSC_TRAMERCIS2_1` | Trasporto merci su strada per tipo di trasporto, classe di percorrenza e titolo di trasporto | `DCSC_TRAMERCIS2` |
| `121_330_DF_DCSC_TRAMERCIS1_1` | Merci trasportate per titolo di trasporto e classe di percorrenza | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_2` | Merci trasportate - tonnellate per territorio di origine e di destinazione e macrobranca merceologica | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_3` | Merci trasportate - tonnellate per territorio di origine e di destinazione e titolo di trasporto | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_4` | Merci trasportate per territorio di origine e titolo di trasporto (trasporto interno) | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_5` | Merci trasportate per territorio di origine e titolo di trasporto (trasporto complessivo) | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_6` | Merci trasportate per territorio di destinazione e titolo di trasporto (trasporto interno) | `DCSC_TRAMERCIS1` |
| `121_330_DF_DCSC_TRAMERCIS1_7` | Merci trasportate per territorio di destinazione e titolo di trasporto (trasporto complessivo) | `DCSC_TRAMERCIS1` |

#### Trasporto aereo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `121_331_DF_DCSC_INDTRAEREO_1` | Voli interni e internazionali | `DCSC_INDTRAEREO` |
| `121_331_DF_DCSC_INDTRAEREO_2` | Voli internazionali per paese di origine/destinazione | `DCSC_INDTRAEREO` |
| `121_331_DF_DCSC_INDTRAEREO_3` | Voli internazionali da e per Linate, Malpensa, Fiumicino | `DCSC_INDTRAEREO` |
| `121_331_DF_DCSC_INDTRAEREO_4` | Dato trimestrale | `DCSC_INDTRAEREO` |

#### Trasporto marittimo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `121_393_DF_DCSC_TRAMAR_1` | Passeggeri e merci | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_2` | Passeggeri per porto di imbarco e sbarco | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_3` | Merci per porto di imbarco e sbarco, tipo di carico e merce NST 2007 | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_4` | Navigazione internazionale per paesi con almeno un milione di tonnellate movimentate e tipo merce NST 2007 | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_5` | Navigazione di cabotaggio per regione italiana di imbarco e sbarco | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_6` | Merci, navi arrivate e tonnellate di stazza lorda per regione | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_7` | Porto e tipo merce NST/R | `DCSC_TRAMAR` |
| `121_393_DF_DCSC_TRAMAR_8` | Navigazione internazionale per paesi con almeno un milione di tonnellate movimentate e tipo merce NST/R | `DCSC_TRAMAR` |

#### Turismo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `122_54_DF_DCSC_TUR_1` | Capacità degli esercizi ricettivi per tipo di esercizio - com. | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_10` | Tipo di località e paese di residenza | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_11` | Per regione e per residenza del cliente - mensili e annuali | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_12` | Per tipo di esercizio e residenza del cliente - annuali | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_13` | Arrivi, presenze, permanenza media - Mensili | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_2` | Dimensione dell'albergo - prov. | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_3` | Movimento dei clienti negli esercizi ricettivi per tipo di esercizio - mensili | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_4` | Residenti per regione di origine | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_5` | Paese di origine | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_6` | Tipo di località | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_7` | Movimento dei clienti negli esercizi ricettivi per tipo di esercizio - annuali | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_8` | Residenti per regione di origine | `DCSC_TUR` |
| `122_54_DF_DCSC_TUR_9` | Paese di origine - prov | `DCSC_TUR` |
| `DF_BULK_DCSC_CAPACOFTUR` | Capacità degli esercizi ricettivi per tipo di alloggio e per comune | `VIRTUALDSD` |
| `DF_BULK_DCSC_OCCUPCOLLE` | Movimento dei clienti (arrivi e presenze) negli esercizi ricettivi per tipologia ricettiva, residenza dei clienti e comune di destinazione | `VIRTUALDSD` |
| `DF_BULK_DCSC_TURISAREA` | Movimento dei clienti (arrivi e presenze) negli esercizi ricettivi per aree e classificazioni territoriali (brand turistici, urbanizzazione, comuni costieri e altre classificazioni) | `VIRTUALDSD` |

#### Spostamenti abituali per andare a scuola e a lavoro

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `83_63_DF_DCCV_AVQ_PERSONE_166` | Spostamenti abituali per andare a scuola | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_167` | Spostamenti verso scuola - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_168` | Spostamenti per andare a lavoro - Età | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_169` | Spostamenti per andare a lavoro - condizione nella professione | `DCCV_AVQ_PERSONE` |
| `83_63_DF_DCCV_AVQ_PERSONE_170` | Spostamenti per andare a lavoro - regioni e tipo di comune | `DCCV_AVQ_PERSONE` |

### Industria e Costruzioni (`Z0600IND`): 84 dataflow

#### Permessi di costruire

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `111_111_DF_DCSC_PERM_RAP1_1` | Nuovi fabbricati residenziali - dal 2010 | `DCSC_PERM_RAP1` |
| `111_111_DF_DCSC_PERM_RAP1_2` | Nuova edilizia non residenziale - dal 2010 | `DCSC_PERM_RAP1` |
| `11_111_DF_DCSC_RESID_CONSTR_1` | Fabbricati residenziali nuovi e relative abitazioni - province e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_10` | Superfici dei fabbricati residenziali nuovi per destinazione d'uso - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_11` | Fabbricati residenziali nuovi e ampliamenti con relative abitazioni per richiedente il titolo abilitativo - regioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_12` | Fabbricati residenziali nuovi per tipologia dell'impianto - ripartizioni e e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_13` | Ampliamenti di fabbricati residenziali con o senza sopraelevazione - ripartizioni e e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_14` | Fabbricati nuovi e ampliamenti di fabbricati destinati a collettività - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_15` | Fabbricati residenziali nuovi e ampliamenti di fabbricati residenziali per piano casa - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_2` | Ampliamenti di fabbricati residenziali - province e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_3` | Fabbricati residenziali nuovi per numero di abitazioni - regioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_4` | Fabbricati residenziali nuovi e ampliamenti per titolo abilitativo - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_5` | Fabbricati residenziali nuovi e ampliamenti per durata prevista dei lavori - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_6` | Abitazioni in fabbricati residenziali nuovi per numero di stanze - province | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_7` | Abitazioni in fabbricati residenziali nuovi per classi di superficie utile abitabile - province | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_8` | Abitazioni in fabbricati residenziali nuovi per numero di stanze e superficie utile abitabile - ripartizioni e classi di comune | `DCSC_RESID_CONSTR` |
| `11_111_DF_DCSC_RESID_CONSTR_9` | Fabbricati residenziali nuovi per numero di piani - regioni e classi di comune | `DCSC_RESID_CONSTR` |
| `1_111_DF_DCSC_PERM_RAP1_SER_INT_1` | Nuovi fabbricati residenziali - dal 2000 al 2009 | `DCSC_PERM_RAP1_SER_INT` |
| `1_111_DF_DCSC_PERM_RAP1_SER_INT_2` | Nuova edilizia non residenziale - dal 2000 al 2009 | `DCSC_PERM_RAP1_SER_INT` |
| `22_222_DF_DCSC_NONRESID_CONSTR_1` | Fabbricati non residenziali nuovi e relative abitazioni - province e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_10` | Ampliamenti di fabbricati non residenziali con o senza sopraelevazione - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_2` | Ampliamenti di fabbricati non residenziali e relative abitazioni - province e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_3` | Fabbricati non residenziali nuovi e ampliamenti per titolo abilitativo - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_4` | Fabbricati non residenziali nuovi e ampliamenti per durata prevista dei lavori - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_5` | Superfici dei fabbricati non residenziali nuovi per destinazione d'uso - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_6` | Superfici degli ampliamenti di fabbricati non residenziali per destinazione d'uso - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_7` | Fabbricati non residenziali nuovi e ampliamenti per destinazione economica - province e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_8` | Fabbricati non residenziali nuovi e ampliamenti per richiedente il titolo abilitativo - regioni e classi di comune | `DCSC_NONRESID_CONSTR` |
| `22_222_DF_DCSC_NONRESID_CONSTR_9` | Fabbricati non residenziali nuovi per tipologia dell'impianto - ripartizioni e classi di comune | `DCSC_NONRESID_CONSTR` |

#### Fiducia delle imprese manifatturiere

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `111_263_DF_DCSC_FIDIMPRMAN_1` | Clima e saldi mensili destagionalizzati | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_10` | Clima, saldi e frequenze mensili grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_11` | Clima, saldi e frequenze mensili grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_12` | Saldi e frequenze mensili grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_13` | Modulo trimestrale imprese esportatrici e capacità produttiva destagionalizzati | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_14` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_15` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_16` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_17` | Clima e saldi mensili destagionalizzati | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_18` | Clima, saldi e frequenze mensili grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_19` | Clima, saldi e frequenze mensili grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_2` | Clima, saldi e frequenze mensili grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_20` | Saldi e frequenze mensili grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_21` | Modulo trimestrale imprese esportatrici e capacità produttiva destagionalizzati | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_22` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_23` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_24` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_3` | Clima, saldi e frequenze mensili grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_4` | Saldi e frequenze mensili grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_5` | Modulo trimestrale imprese esportatrici e capacità produttiva destagionalizzati | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_6` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi - rip. | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_7` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per Ateco | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_8` | Modulo trimestrale imprese esportatrici e capacità produttiva grezzi per classe di addetti | `DCSC_FIDIMPRMAN` |
| `111_263_DF_DCSC_FIDIMPRMAN_9` | Clima e saldi mensili destagionalizzati | `DCSC_FIDIMPRMAN` |

#### Fiducia delle imprese costruzioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `111_40_DF_DCSC_FIDIMPRCOSTR_1` | Clima e saldi destagionalizzati - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_2` | Clima, saldi e frequenze grezzi per divisioni delle costruzioni - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_3` | Durata di attività assicurata grezzi - trimestrali | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_4` | Clima e saldi destagionalizzati - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_5` | Clima, saldi e frequenze grezzi per divisioni delle costruzioni - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_6` | Durata di attività assicurata grezzi - trimestrali | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_7` | Clima e saldi destagionalizzati - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_8` | Clima, saldi e frequenze grezzi per divisioni delle costruzioni - mensili | `DCSC_FIDIMPRCOSTR` |
| `111_40_DF_DCSC_FIDIMPRCOSTR_9` | Durata di attività assicurata grezzi - trimestrali | `DCSC_FIDIMPRCOSTR` |

#### Indice del fatturato dell'industria

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `114_191_DF_DCSC_ORDFATT_1` | Fatturato dei prodotti industriali - Mensili (base 2015) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_10` | Volume del fatturato industriale - Mensili (base 2021) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_2` | Indice di volume del fatturato manifatturiero - Mensili (base 2015) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_3` | Nuovi ordinativi dei prodotti industriali - Mensili (base 2015 - dati fino a dicembre 2020) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_4` | Nuovi ordinativi - Mensili (base 2010) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_5` | Fatturato - Mensili (base 2010) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_6` | Volume del fatturato manifatturiero - Mensili (base 2010) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_7` | Nuovi ordinativi - Mensili (base 2005) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_8` | Fatturato - Mensili (base 2005) | `DCSC_ORDFATT` |
| `114_191_DF_DCSC_ORDFATT_9` | Valore del fatturato industriale - Mensili (base 2021) | `DCSC_ORDFATT` |

#### Produzione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `115_168_DF_DCSP_PRODCOM_1` | Produzione industriale per settore economico (Ateco 2 cifre) | `DCSP_PRODCOM` |
| `115_168_DF_DCSP_PRODCOM_2` | Produzione in valore e quantità per singolo prodotto (Prodcom) | `DCSP_PRODCOM` |
| `115_168_DF_DCSP_PRODCOM_3` | Produzione in valore e quantità per tutti i prodotti (Prodcom) | `DCSP_PRODCOM` |
| `115_333_DF_DCSC_INDXPRODIND_1_1` | Indice della produzione industriale - Mensili (base 2015) | `DCSC_INDXPRODIND_1` |
| `115_333_DF_DCSC_INDXPRODIND_1_2` | Dettaglio settori economici (Ateco 4 cifre) | `DCSC_INDXPRODIND_1` |
| `115_333_DF_DCSC_INDXPRODIND_1_4` | Mensili (base 2010) | `DCSC_INDXPRODIND_1` |
| `115_333_DF_DCSC_INDXPRODIND_1_5` | Mensili (base 2005) | `DCSC_INDXPRODIND_1` |
| `115_333_DF_DCSC_INDXPRODIND_1_6` | Indice della produzione industriale - Mensili (base 2021) | `DCSC_INDXPRODIND_1` |
| `115_362_DF_DCSC_INDXPRODCOSTR_1_1` | Indice della produzione nelle costruzioni - Mensili (base 2015) | `DCSC_INDXPRODCOSTR_1` |
| `115_362_DF_DCSC_INDXPRODCOSTR_1_2` | Mensili (base 2010) | `DCSC_INDXPRODCOSTR_1` |
| `115_362_DF_DCSC_INDXPRODCOSTR_1_3` | Mensili (base 2005) | `DCSC_INDXPRODCOSTR_1` |
| `115_362_DF_DCSC_INDXPRODCOSTR_1_4` | Indice della produzione nelle costruzioni - Mensili (base 2021) | `DCSC_INDXPRODCOSTR_1` |

### Assistenza e previdenza (`Z0800SSW`): 64 dataflow

#### Pensionati

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `46_812_DF_DCAR_PENSIONATI2_1` | Principali dati | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_2` | Importo mensile - prov. | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_3` | Età - prov. | `DCAR_PENSIONATI2` |
| `46_812_DF_DCAR_PENSIONATI2_4` | Indicatori - reg. | `DCAR_PENSIONATI2` |

#### Pensioni

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `46_813_DF_DCAR_PENSIONI2_1` | Principali dati | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_2` | Importo mensile - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_3` | Età del beneficiario - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_4` | Ivs e indennitarie - importo, settore e ex professione - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_5` | Ivs e indennitarie - età, settore e ex professione - prov. | `DCAR_PENSIONI2` |
| `46_813_DF_DCAR_PENSIONI2_6` | Indicatori - reg. | `DCAR_PENSIONI2` |

#### Servizi sociali e socio-educativi

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `47_1219_DF_DCIS_SPESESERSOC1_RP_1` | Utenti e spesa - reg. | `DCIS_SPESESERSOC1_RP` |
| `47_1219_DF_DCIS_SPESESERSOC1_RP_2` | Spesa per ente gestore - reg. | `DCIS_SPESESERSOC1_RP` |
| `47_850_DF_DCIS_SERVSOCEDU1_1` | Indicatori - prov. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_2` | Servizi offerti dai comuni - reg. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_3` | Servizi offerti dai comuni - prov. e com. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_4` | Servizi offerti dai comuni - ambiti territoriali sociali (Ats) | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_5` | Servizi sul territorio - reg. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_6` | Servizi sul territorio - prov. e com. | `DCIS_SERVSOCEDU1` |
| `47_850_DF_DCIS_SERVSOCEDU1_7` | Servizi sul territorio - ambiti territoriali sociali (Ats) | `DCIS_SERVSOCEDU1` |
| `47_940_DF_DCIS_SPESESERSOC1_1` | Indicatori - prov. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_2` | Spesa per ente gestore - reg. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_3` | Utenti e spesa - reg. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_4` | Utenti e spesa - prov. e com. | `DCIS_SPESESERSOC1` |
| `47_940_DF_DCIS_SPESESERSOC1_5` | Utenti e spesa - Ambiti territoriali sociali (Ats) | `DCIS_SPESESERSOC1` |
| `DF_BULK_DCIS_SPESESERSOC1` | Interventi e servizi sociali dei comuni - BULKDOWNLOAD | `VIRTUALDSD` |

#### Assistenza residenziale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `49_23_DF_DCIS_POSTILETTOPRESIDI_1` | Presidi residenziali socio-assistenziali (serie interrotte) | `DCIS_POSTILETTOPRESIDI` |
| `49_37_DF_DCIS_PRESIDI1_1` | Strutture - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_10` | Posti letto per tipo di gestore - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_11` | Personale - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_2` | Posti letto per tipo di utenza e tipo di residenzialità | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_3` | Posti letto per tipo di utenza e funzione di protezione sociale | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_4` | Posti letto per tipo di utenza e livello di assistenza sanitaria | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_5` | Posti letto per tipo di utenza - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_6` | Posti letto per tipo di residenzialità - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_7` | Posti letto per funzione di protezione sociale - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_8` | Posti letto per livello di assistenza sanitaria - reg. | `DCIS_PRESIDI1` |
| `49_37_DF_DCIS_PRESIDI1_9` | Posti letto per natura giuridica del titolare e finanziamenti pubblici - reg. | `DCIS_PRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_1` | Ospiti dei presidi residenziali socio-assistenziali e socio-sanitari - Principali dati | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_10` | Minori dimessi per tipo di destinazione - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_11` | Adulti per età - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_12` | Adulti per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_13` | Adulti per carattere di residenzialità - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_14` | Adulti per funzione della protezione sociale - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_15` | Adulti per livello di assistenza sanitaria - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_16` | Anziani per età e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_17` | Anziani per tipo di residenzialità - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_18` | Anziani per genere e funzione della protezione sociale - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_19` | Anziani per genere e livello di assistenza sanitaria - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_2` | Minori per età - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_20` | Stranieri per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_21` | Stranieri minori per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_22` | Stranieri minori per tipo di disagio - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_23` | Stranieri minori per motivo ingresso - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_24` | Stranieri adulti per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_25` | Stranieri anziani per genere e tipo di disagio - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_26` | Minori per provenienza - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_27` | Stranieri minori per provenienza - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_3` | Minori per genere - reg. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_4` | Minori per tipo di disagio - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_5` | Minori per tipo di residenzialità - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_6` | Minori per funzione della protezione sociale - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_7` | Minori per livello di assistenza sanitaria - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_8` | Minori per motivo di ingresso - rip. | `DCIS_OSPITIPRESIDI1` |
| `49_62_DF_DCIS_OSPITIPRESIDI1_9` | Minori per condizione di adottabilità - rip. | `DCIS_OSPITIPRESIDI1` |

### Censimento Agricoltura 2010 e censimenti precedenti (`Z1420AGR_CENS2010`): 52 dataflow

#### Censimento agricoltura 2000

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CAG2000_1` | Censimento agricoltura 2000 | `VIRTUALDSD` |

#### Dati per centro aziendale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CAG2010_DICA_ALLEVAMENTI` | Consistenza degli allevamenti | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_ALLEVAMENTIBIO` | Consistenza degli allevamenti biologici certificati | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_ALLEVAMENTIDOP` | Consistenza degli allevamenti DOP e/o IGP | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_ATTIVCON` | Attività remunerative connesse alle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_ATTIVCONBIO` | Attività remunerative connesse alle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CAPOAZ` | Capo azienda | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CAPOAZBIO` | Capo azienda delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_COMMERCIALIZ` | Commercializzazione delle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_COMMERCIALIZBIO` | Commercializzazione delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CONTOTERZ` | Contoterzismo delle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CONTOTERZBIO` | Contoterzismo delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CONTRICAUT` | Altre informazioni economiche delle aziende agricole | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_CONTRICAUTBIO` | Altre informazioni economiche delle aziende agricole biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZALL` | Stabulazione del bestiame | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZALLBIO` | Stabulazione del bestiame delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZEXP` | Letame e liquame portati fuori dall'azienda | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZEXPBIO` | Letame e liquame portati fuori dall'azienda biologica | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZIMP` | Impianti di stoccaggio e trattamento degli effluenti zootecnici | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZIMPBIO` | Impianti di stoccaggio e trattamento degli effluenti zootecnici delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZPAS` | Pascolo del bestiame | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GAEZPASBIO` | Pascolo del bestiame delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSCON` | Metodi di produzione dei seminativi | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSCONBIO` | Metodi di produzione dei seminativi delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSGES` | Metodi di produzione delle legnose agrarie | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSGESBIO` | Metodi di produzione delle legnose agrarie delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSZOO` | Applicazione degli effluenti zootecnici | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_GCSZOOBIO` | Applicazione degli effluenti zootecnici delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IMPENRIN` | Impianti di produzione di energia rinnovabile delle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IMPENRINBIO` | Impianti di produzione di energia rinnovabile delle aziende agricole biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IRRIGAB` | Aziende e superficie irrigabile | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IRRIGAB_BIO` | Aziende biologiche e superficie irrigabile | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IRRIGATFG` | Aziende, superficie irrigata e volumi irrigui | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_IRRIGATFG_BIO` | Aziende biologiche, superficie irrigata e volumi irrigui | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_MANODOPALTR1` | Altra manodopera aziendale | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_MANODOPALTRBIO` | Altra manodopera delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_MANODOPFAM` | Manodopera familiare | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_MANODOPFAMBIO` | Manodopera familiare delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTAUS2` | Altre caratteristiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTAUSBIO` | Altre caratteristiche delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTAUSDOP` | Altre caratteristiche delle aziende DOP e/o IGP | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTGEN` | Caratteristiche delle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTGENBIO` | Caratteristiche delle aziende biologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_NOTGENDOP` | Caratteristiche delle aziende DOP e/o IGP | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_SERIESTOR1` | Serie storiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_TIPOLOGIA` | Caratteristiche tipologiche | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_UTILTERR` | Utilizzazione del terreno delle aziende | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_UTILTERRBIO` | Utilizzazione del terreno condotto con metodo biologico | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_UTILTERRDOP` | Utilizzazione del terreno per coltivazioni DOP e/o IGP | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_VITE` | Notizie sulla vite e relativo materiale di propagazione | `VIRTUALDSD` |

#### Dati riferiti al Comune di localizzazione dei terreni/allevamenti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CAG2010_DICA_ALLEVAMENTIUBI` | Consistenza degli allevamenti per ubicazione delle unità agricole | `VIRTUALDSD` |
| `DF_BULK_CAG2010_DICA_UTILTERRUBI` | Utilizzazione del terreno per ubicazione delle unità agricole | `VIRTUALDSD` |

### Censimento permanente delle Istituzioni Pubbliche (`Z1310PUB_INST_CENS`): 48 dataflow

#### Istituzioni, risorse umane e genere

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1096_DF_DICA_IPSTRIPNP_1` | Istituzioni, risorse umane e genere - Dati di sintesi | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_10` | Istituzioni, risorse umane e genere - Ateco (categorie) | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_11` | Istituzioni, risorse umane e genere - Ateco (classi), classe dei dipendenti, sesso dei dipendenti | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_12` | Istituzioni, risorse umane e genere - Ateco (categorie) | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_13` | Istituzioni, risorse umane e genere - Ateco (categorie), classe dei volontari | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_2` | Istituzioni, risorse umane e genere - Ateco (categorie), forma giuridica e classe di unità locali | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_3` | Istituzioni, risorse umane e genere - Ateco (categorie), forma giuridica e classe della risorsa umana | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_4` | Istituzioni, risorse umane e genere - Ateco (categorie), classe del personale effettivo in servizio | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_5` | Istituzioni, risorse umane e genere - Ateco (categorie), classe dei dipendenti | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_6` | Istituzioni, risorse umane e genere - Ateco (categorie), classe dei volontari | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_7` | Istituzioni, risorse umane e genere - Ateco (gruppi), classe del personale effettivo in servizio | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_8` | Istituzioni, risorse umane e genere - Ateco (gruppi), classe dei dipendenti | `DICA_IPSTRIPNP` |
| `741_1096_DF_DICA_IPSTRIPNP_9` | Istituzioni, risorse umane e genere - Ateco (classi), classe del personale effettivo in servizio, sesso del personale effettivo in servizio | `DICA_IPSTRIPNP` |

#### Istituzioni, risorse umane e genere - dati comunali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1097_DF_DICA_IPSTRIPCOM_1` | Istituzioni, risorse umane e genere - dati comunali - Dati di sintesi | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_10` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi) | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_11` | Istituzioni, risorse umane e genere - dati comunali - Ateco (divisioni), classe dei dipendenti, sesso dei dipendenti | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_12` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi) | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_2` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe di unità locali | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_3` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe della risorsa umana nel complesso | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_4` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe del personale effettivo in servizio | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_5` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe dei dipendenti | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_6` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe dei volontari | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_7` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe del personale effettivo in servizio | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_8` | Istituzioni, risorse umane e genere - dati comunali - Ateco (gruppi), classe dei dipendenti | `DICA_IPSTRIPCOM` |
| `741_1097_DF_DICA_IPSTRIPCOM_9` | Istituzioni, risorse umane e genere - dati comunali - Ateco (divisioni), classe del personale effettivo in servizio, sesso del personale effettivo in servizio | `DICA_IPSTRIPCOM` |

#### Unità locali, risorse umane e genere

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1098_DF_DICA_IPSTRULNP_1` | Unità locali, risorse umane e genere - Dati di sintesi | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_10` | Dipendenti - Ateco (classi), classe del dipendenti, sesso del dipendenti | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_2` | Unità locali - Ateco (categorie), titolo di possesso, classe di superficie delle unità locali | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_3` | Unità locali con personale effettivo in servizio - Ateco (categorie), classe del personale effettivo in servizio, sesso del personale effettivo in servizio | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_4` | Unità locali con dipendenti - Ateco (categorie), classe dei dipendenti, sesso dei dipendenti | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_5` | Unità locali - Ateco (categorie), classe dei dipendenti | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_6` | Unità locali - Ateco (categorie), classe del personale effettivo in servizio | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_7` | Personale effettivo in servizio - Ateco (categorie) | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_8` | Personale effettivo in servizio - Ateco (classi), classe del personale effettivo in servizio, sesso del personale effettivo in servizio | `DICA_IPSTRULNP` |
| `741_1098_DF_DICA_IPSTRULNP_9` | Dipendenti - Ateco (categorie) | `DICA_IPSTRULNP` |

#### Unità locali, risorse umane e genere - dati comunali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1099_DF_DICA_IPSTRULCOM_1` | Unità locali, risorse umane e genere - dati comunali - Dati di sintesi | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_2` | Unità locali - Ateco (gruppi), classe del personale effettivo in servizio | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_3` | Unità locali - Ateco (gruppi), classe dei dipendenti | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_4` | Unità locali - Ateco (gruppi), titolo di possesso, classe di superficie delle unità locali | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_5` | Unità locali con personale effettivo in servizio - Ateco (gruppi), classe del personale, sesso del personale effettivo | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_6` | Personale effettivo in servizio - Ateco (divisioni), classe del personale effettivo in servizio, sesso del personale effettivo in servizio | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_7` | Personale effettivo in servizio - Ateco (gruppi) | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_8` | Dipendenti - Ateco (divisioni), classe dei dipendenti, sesso dei dipendenti | `DICA_IPSTRULCOM` |
| `741_1099_DF_DICA_IPSTRULCOM_9` | Dipendenti - Ateco (gruppi) | `DICA_IPSTRULCOM` |

#### Occupazione per tipologia contrattuale e regime orario

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1100_DF_DICA_IPO_1` | Occupazione per tipologia contrattuale e regime orario - Occupazione per tipologia contrattuale e regime orario | `DICA_IPO` |

#### Attività formativa del personale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `741_1101_DF_DICA_IPIF_1` | Attività formativa del personale - Dati di sintesi | `DICA_IPIF` |
| `741_1101_DF_DICA_IPIF_2` | Attività formativa del personale - Classe di personale effettivo, tipo di attività formativa | `DICA_IPIF` |
| `741_1101_DF_DICA_IPIF_3` | Attività formativa del personale - Classe di personale effettivo, attività formativa, ore di formazione e partecipanti | `DICA_IPIF` |

### Censimento popolazione e abitazioni 2011 (`Z1400POP_CENS2011`): 47 dataflow

#### Alloggi ed edifici

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_ABIT_PR` | Abitazioni occupate da persone residenti | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_ABIT_PR_COM` | Abitazioni occupate da persone residenti - Dati comunali | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_ALLOGGI` | Alloggi | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_EDIFICI1` | Edifici | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_EDIFICI1_COM` | Edifici per stato d'uso | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_EDIFICIRES` | Edifici residenziali | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_STANZE` | Stanze in abitazioni occupate da persone residenti | `VIRTUALDSD` |

#### Serie storiche

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_ALLOGGI` | Alloggi | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT` | Caratteristiche delle famiglie | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POP_RESPRE` | Popolazione residente e popolazione presente | `VIRTUALDSD` |

#### Caratteristiche dell'attività lavorativa

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_CARATT_ATTL` | Caratteristiche dell'attività lavorativa | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_CARATT_ATTL_COM` | Occupati per sezioni di attività economica - Dati comunali | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_CARATT_ATTL_TS` | Occupati e in cerca di prima occupazione per titolo di studio | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_INDIC_LAV` | Indicatori relativi al lavoro | `VIRTUALDSD` |

#### Popolazione legale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_COMPOPDEF` | Numero di comuni e popolazione residente - Dati definitivi | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POPLEGALE` | Popolazione residente - Dati definitivi | `VIRTUALDSD` |

#### Primi Risultati

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_COMPOP` | Numero di comuni e popolazione residente - Dati provvisori | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POPALED` | Popolazione residente, alloggi ed edifici - Dati provvisori | `VIRTUALDSD` |

#### Condizione professionale o non professionale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_CONDPROF` | Condizione professionale o non professionale della popolazione residente | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_CONDPROF_COP` | Condizione professionale o non professionale dei componenti della coppia | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_CONDPROF_NUC` | Condizione professionale o non professionale dei nuclei familiari costituiti da un solo genitore | `VIRTUALDSD` |

#### Convivenze (Ist. religiosi, assistenziali, di cura, ecc.)

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_CONV` | Convivenze | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POPINCV` | Popolazione in convivenza | `VIRTUALDSD` |

#### Famiglie

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_COPPIE1` | Coppie | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAMST_CARATT` | Famiglie con almeno uno straniero residente | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAMST_CARATT1` | Famiglie con almeno uno straniero residente per tipologia della famiglia | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_ABITBS` | Famiglie per caratteristiche dell'abitazione e beni e servizi posseduti | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_ABITED` | Famiglie in abitazione per caratteristiche dell'abitazione e dell'edificio | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT` | Caratteristiche delle famiglie | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT1` | Famiglie per titolo di godimento | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT4` | Famiglie per tipologia di famiglia | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT5` | Famiglie per caratteristiche della persona di riferimento | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_NUCLEI` | Nuclei familiari | `VIRTUALDSD` |

#### Istruzione e formazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_FORMAZIONE1` | Popolazione residente che ha concluso o frequenta corsi di formazione professionale | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_GRADOISTR` | Grado di istruzione della popolazione residente di 6 anni e più | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_GRADOISTR1` | Grado di istruzione dettagliato della popolazione residente di 6 anni e più | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_INDIC_EDU` | Indicatori relativi all'istruzione | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_ISCRFREQ` | Popolazione residente che frequenta o è iscritta ad un corso regolare di studi | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_TITPOST` | Popolazione residente che ha conseguito titoli di studio post-laurea o post-diploma AFAM | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_TITSTUDIO` | Titolo di studio della popolazione residente di 6 anni e più | `VIRTUALDSD` |

#### Tipo di località abitata

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_LCAB_AE` | Abitazioni ed edifici per tipo di località abitata | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_LCAB_PF` | Popolazione residente e famiglie per tipo di località abitata | `VIRTUALDSD` |

#### Pendolarismo

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_PEND` | Spostamenti per studio o lavoro | `VIRTUALDSD` |

#### Popolazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_CPO2011_DICA_POPINALL` | Popolazione residente in famiglia che vive in alloggio | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POPINFM` | Popolazione residente in famiglia | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POPINFM1` | Popolazione residente in famiglia per tipologia della famiglia | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POP_RESPRE` | Popolazione residente e popolazione presente | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POP_RSPR_CITT1` | Popolazione residente per cittadinanza - comuni | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POP_RSPR_CITT2` | Popolazione residente per cittadinanza | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_POP_RS_DMP1` | Popolazione residente: luogo di nascita e dimora precedente | `VIRTUALDSD` |

### Censimento Agricoltura 2020 (`Z1100AGR`): 35 dataflow

#### Dati per centro aziendale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DCAT_CENSAGRIC2020_AGE_INF` | Aziende per tipo di informatizzazione ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_INF` |
| `DCAT_CENSAGRIC2020_GAIN` | Aziende con attività connesse | `DCAT_CENSAGRIC2020_GAIN` |
| `DF_CENSAGRIC2020_AGE_TRA` | Aziende con corsi di formazione per età del capo azienda | `DCAT_CENSAGRIC2020_AGE` |
| `DF_DCAT_CENSAGRIC2020_AGE` | Aziende e superficie utilizzata e aziende biologiche, per età del capo azienda | `DCAT_CENSAGRIC2020_AGE` |
| `DF_DCAT_CENSAGRIC2020_AGE_ASS` | Aziende per tipo di associazionismo ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_ASS` |
| `DF_DCAT_CENSAGRIC2020_AGE_EDU` | Aziende per titolo di studio ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_EDU` |
| `DF_DCAT_CENSAGRIC2020_AGE_GAIN` | Aziende con attività connesse per età del capo azienda | `DCAT_CENSAGRIC2020_AGE_GAIN` |
| `DF_DCAT_CENSAGRIC2020_AGE_INV` | Aziende per tipo di investimento ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_INV` |
| `DF_DCAT_CENSAGRIC2020_AGE_MANDUR` | Aziende per durata della conduzione ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_MANDUR` |
| `DF_DCAT_CENSAGRIC2020_AGE_MANTOV` | Aziende per soggetto da cui è stata rilevata la conduzione, per età del capo azienda | `DCAT_CENSAGRIC2020_AGE_MANTOV` |
| `DF_DCAT_CENSAGRIC2020_AGE_MAR` | Aziende per tipo di commercializzazione ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_MAR` |
| `DF_DCAT_CENSAGRIC2020_AGE_OWN` | Aziende e superifici per titolo di possesso ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_OWN` |
| `DF_DCAT_CENSAGRIC2020_AGE_SELF` | Aziende per autoconsumo della produzione finale ed età del capo azienda | `DCAT_CENSAGRIC2020_AGE_SELF` |
| `DF_DCAT_CENSAGRIC2020_CATTLE_ALL` | Aziende e capi per tipo di allevamento | `DCAT_CENSAGRIC2020_CATTLE` |
| `DF_DCAT_CENSAGRIC2020_CROPS_ALL` | Aziende con superficie agricola utilizzata per tipo di coltivazione | `DCAT_CENSAGRIC2020_CROPS` |
| `DF_DCAT_CENSAGRIC2020_ECSIZE_ALL` | Dimensione economica e orientamento tecnico economico | `DCAT_CENSAGRIC2020_ECSIZE` |
| `DF_DCAT_CENSAGRIC2020_INV_ALL` | Aziende con investimenti | `DCAT_CENSAGRIC2020_INV` |
| `DF_DCAT_CENSAGRIC2020_IRRSIS` | Aziende e superfici irrigate per sistema di irrigazione | `DCAT_CENSAGRIC2020_IRRSIS` |
| `DF_DCAT_CENSAGRIC2020_IRRSOU` | Aziende e superfici irrigate per fonte di approvvigionamento | `DCAT_CENSAGRIC2020_IRRSOU` |
| `DF_DCAT_CENSAGRIC2020_LABCAT_ALL` | Aziende e giornate di lavoro per sesso e categoria di manodopera | `DCAT_CENSAGRIC2020_LABCAT` |
| `DF_DCAT_CENSAGRIC2020_LEGOWN_ALL` | Aziende e superfici per forma giuridica e titolo di possesso | `DCAT_CENSAGRIC2020_LEGOWN` |
| `DF_DCAT_CENSAGRIC2020_ORG_CATTLE_ALL` | Aziende e capi per tipo di allevamento biologico | `DCAT_CENSAGRIC2020_CATTLE` |
| `DF_DCAT_CENSAGRIC2020_ORG_CROPS` | Aziende con superfice biologica per tipo di coltivazione | `DCAT_CENSAGRIC2020_CROPS` |
| `DF_DCAT_CENSAGRIC2020_QUAL_ALL` | Numero e giornate di lavoro del capo azienda per titolo di studio, categoria di manodopera del capo azienda, sesso, età del capo azienda | `DCAT_CENSAGRIC2020_QUAL` |
| `DF_DCAT_CENSAGRIC2020_SAU_AZONE_ALL` | Aziende per classi di superfici (SAU) e zona altimetrica | `DCAT_CENSAGRIC2020_SAU_AZONE` |
| `DF_DCAT_CENSAGRIC2020_SAU_SELF` | Aziende per quota di autoconsumo | `DCAT_CENSAGRIC2020_SAU_SELF` |
| `DF_DCAT_CENSAGRIC2020_SAU_SUBC` | Aziende per tipo di contoterzismo e classe di superfice | `DCAT_CENSAGRIC2020_SAU_SUBC` |
| `DF_DCAT_CENSAGRIC2020_SAU_TURN` | Aziende per fonte di ricavo e classe di superfice | `DCAT_CENSAGRIC2020_SAU_TURN` |
| `DF_DCAT_CENSAGRIC2020_SURF_ALL` | Aziende agricole e superfici | `DCAT_CENSAGRIC2020_SURF` |
| `DF_DCAT_CENSAGRIC2020_SURF_IRRCROPS` | Aziende e superfici irrigate per tipo di coltivazione | `DCAT_CENSAGRIC2020_IRRCROPS` |
| `DF_DCAT_CENSAGRIC2020_SURF_IRR_CONS` | Aziende e superfici irrigabili, irrigate, consulenza irrigua | `DCAT_CENSAGRIC2020_SURF` |
| `DF_DCAT_CENSAGRIC2020_TRAI_ALL` | Capi azienda con corsi di formazione, per sesso ed età | `DCAT_CENSAGRIC2020_TRAI` |

#### Dati riferiti al Comune di localizzazione dei terreni/allevamenti

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_DCAT_CENSAGRIC2020_AU_CATTLE_1` | Unità agricole e numero di capi per tipo di allevamento e zona altimetrica | `DCAT_CENSAGRIC2020_UA_CATTLE` |
| `DF_DCAT_CENSAGRIC2020_UA_CROPS_1` | Unità agricole e superfici per zona altimentrica | `DCAT_CENSAGRIC2020_UA_CROPS` |
| `DF_DCAT_CENSAGRIC2020_UA_CROPS_2` | Unità agricole con superficie agricola utilizzata per tipo di coltivazione e zona altimetrica | `DCAT_CENSAGRIC2020_UA_CROPS` |

### Censimento permanente delle Istituzioni Non Profit (`Z1320NOPRO_INST`): 26 dataflow

#### Attività prevalente

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1088_DF_DICA_N01SS_1` | Attività prevalente - Dati di sintesi | `DICA_N01SS` |
| `740_1088_DF_DICA_N01SS_2` | Attività prevalente - Forma giuridica | `DICA_N01SS` |
| `740_1088_DF_DICA_N01SS_3` | Attività prevalente - Attività economica | `DICA_N01SS` |
| `740_1088_DF_DICA_N01SS_4` | Attività prevalente - Finanziamento prevalente | `DICA_N01SS` |
| `740_1088_DF_DICA_N01SS_5` | Attività prevalente - Orientamento istituzione | `DICA_N01SS` |

#### Risorse umane complessive

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1089_DF_DICA_N01C_1` | Risorse umane complessive - Dati di sintesi | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_2` | Risorse umane complessive - Istituzioni non profit | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_3` | Risorse umane complessive -Risorse economiche | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_4` | Risorse umane complessive - Risorse umane | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_5` | Istituzioni non profit per caratteristiche istituzione | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_6` | Risorse umane complessive - Risorse economiche per caratteristiche istituzione | `DICA_N01C` |
| `740_1089_DF_DICA_N01C_7` | Risorse umane complessive - Risorse umane per caratteristiche istituzione | `DICA_N01C` |

#### Mission

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1090_DF_DICA_N02M_1` | Mission - Dati di sintesi | `DICA_N02M` |
| `740_1090_DF_DICA_N02M_2` | Mission - Periodo di assunzione della forma giuridica | `DICA_N02M` |
| `740_1090_DF_DICA_N02M_3` | Mission - Attività economica | `DICA_N02M` |
| `740_1090_DF_DICA_N02M_4` | Mission - Finanziamento prevalente | `DICA_N02M` |
| `740_1090_DF_DICA_N02M_5` | Mission - Orientamento istituzione | `DICA_N02M` |

#### Istituzioni e risorse umane complessive

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1091_DF_DICA_N03G_1` | Istituzioni e risorse umane complessive - Dati di sintesi | `DICA_N03G` |
| `740_1091_DF_DICA_N03G_2` | Istituzioni e risorse umane complessive - Attività economica | `DICA_N03G` |
| `740_1091_DF_DICA_N03G_3` | Istituzioni e risorse umane complessive -Orientamento istituzione | `DICA_N03G` |
| `740_1091_DF_DICA_N03G_4` | Istituzioni e risorse umane complessive -Finanziamento prevalente | `DICA_N03G` |
| `740_1091_DF_DICA_N03G_5` | Istituzioni e risorse umane complessive - ICNPO prevalente (completa) | `DICA_N03G` |

#### Risorse umane retribuite

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1092_DF_DICA_N05W_1` | Risorse umane retribuite | `DICA_N05W` |

#### Risorse economiche

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `740_1120_DF_DICA_N03B_1` | Risorse economiche - Dati di sintesi | `DICA_N03B` |
| `740_1120_DF_DICA_N03B_2` | Risorse economiche - Entrate registrate, classe delle risorse umane | `DICA_N03B` |
| `740_1120_DF_DICA_N03B_3` | Risorse economiche - Uscite registrate, classe delle risorse umane | `DICA_N03B` |

### Pubbliche amministrazioni e istituzioni private (`Z0910PUB`): 21 dataflow

#### Indicatori di bilancio e dati sul personale delle unità istituzionali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `123_712_DF_DCAR_INDBILPER_1` | Indicatori di bilancio e dati sul personale delle unità istituzionali | `DCAR_INDBILPER` |

#### Numero e tipo di unità istituzionali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `123_713_DF_DCAR_UI_1` | Numero e tipo di unità istituzionali | `DCAR_UI` |

#### Attività e organizzazione delle unità istituzionali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `123_840_DF_DCAR_INDCENS_PA_1` | Indicatori | `DCAR_INDCENS_PA` |
| `123_840_DF_DCAR_INDCENS_PA_2` | Funzionalità di alcuni servizi | `DCAR_INDCENS_PA` |

#### Conti delle unità istituzionali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `124_1156_DF_DCAR_STATPAT_UNI_1` | Stato patrimoniale delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_STATPAT_UNI` |
| `124_1157_DF_DCAR_CONTECON_UNI_1` | Conto economico delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_CONTECON_UNI` |
| `124_229_DF_DCAR_STATPATCC_1` | Stato patrimoniale delle camere di commercio (euro) | `DCAR_STATPATCC` |
| `124_231_DF_DCAR_ENTIST_1` | Entrate delle unità istituzionali locali (euro) | `DCAR_ENTIST` |
| `124_232_DF_DCAR_SPEIST_1` | Spese delle unità istituzionali locali (euro) | `DCAR_SPEIST` |
| `124_233_DF_DCAR_ENTIST_PA_1` | Entrate del Rendiconto Generale dello Stato (euro) | `DCAR_ENTIST_PA` |
| `124_234_DF_DCAR_SPEIST_PA_1` | Spese del Rendiconto Generale dello Stato (euro) | `DCAR_SPEIST_PA` |
| `124_234_DF_DCAR_SPEIST_PA_2` | Spese delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_SPEIST_PA` |
| `124_322_DF_DCAR_CONTECON_CC_1` | Conto economico delle camere di commercio (euro) | `DCAR_CONTECON_CC` |
| `124_722_DF_DCAR_CONTECON_ASLAO_1` | Conto economico delle Asl, aziende ospedaliere, aziende ospedaliere universitarie, Policlinici e IRCCS (migliaia di euro) | `DCAR_CONTECON_ASLAO` |
| `24_233_DF_DCAR_ENTIST_PA_2` | Entrate delle università, politecnici ed istituti di istruzione universitaria (euro) | `DCAR_ENTIST_PA` |

#### Enti previdenziali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `160_233_DF_DCAR_ENTPREVDIP_1` | Enti previdenziali - numero di dipendenti | `DCAR_ENTPREVDIP` |
| `160_234_DF_DCAR_ENTPREVSPE_1` | Enti previdenziali - spese (migliaia di euro) | `DCAR_ENTPREVSPE` |
| `160_235_DF_DCAR_ENTPREVENT_1` | Enti previdenziali - entrate (migliaia di euro) | `DCAR_ENTPREVENT` |
| `160_753_DF_DCAR_ENTPREVDIP_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - numero di dipendenti | `DCAR_ENTPREVDIP_PA` |
| `160_754_DF_DCAR_ENTPREVENT_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - entrate (migliaia di euro) | `DCAR_ENTPREVENT_PA` |
| `160_755_DF_DCAR_ENTPREVSPE_PA_1` | Enti nazionali di previdenza e assistenza sociale S13 - spese (migliaia di euro) | `DCAR_ENTPREVSPE_PA` |

### Caratteristiche del territorio (`Z0930TER`): 21 dataflow

#### Superfici esposte a rischio idrogeologico

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DCCV_CARGEOMOR_COM` | Superfici esposte a rischio idrogeologico | `DCCV_CARGEOMOR_COM` |

#### Superfici territoriali

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DCCV_CARGEOMOR_ST_COM` | Superfici territoriali | `DCCV_CARGEOMOR_ST_COM` |

#### Bes dei territori

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BES_TERRIT_0` | Indicatori per singolo territorio | `BES_TERRIT` |
| `DF_BES_TERRIT_0T` | Indicatori e territorio | `BES_TERRIT` |
| `DF_BES_TERRIT_1` | Salute | `BES_TERRIT` |
| `DF_BES_TERRIT_10` | Ambiente | `BES_TERRIT` |
| `DF_BES_TERRIT_11` | Innovazione, ricerca e creatività | `BES_TERRIT` |
| `DF_BES_TERRIT_12` | Qualità dei servizi | `BES_TERRIT` |
| `DF_BES_TERRIT_2` | Istruzione e formazione | `BES_TERRIT` |
| `DF_BES_TERRIT_3` | Lavoro e conciliazione dei tempi di vita | `BES_TERRIT` |
| `DF_BES_TERRIT_4` | Benessere economico | `BES_TERRIT` |
| `DF_BES_TERRIT_5` | Relazioni sociali | `BES_TERRIT` |
| `DF_BES_TERRIT_6` | Politica e istituzioni | `BES_TERRIT` |
| `DF_BES_TERRIT_7` | Sicurezza | `BES_TERRIT` |
| `DF_BES_TERRIT_9` | Paesaggio e patrimonio culturale | `BES_TERRIT` |

#### Indice composito di fragilità comunale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_COMP_FRA_IND_MUN` | Nota metodologica - Indice composito di fragilità comunale (Italia 2021=100) | `VIRTUALDSD` |
| `DF_BULK_COMP_FRA_IND_MUN_B2018` | Nota metodologica - Indice composito di fragilità comunale (Italia 2018 = 100) | `VIRTUALDSD` |
| `DF_COMP_FRA_IND_MUNICIPAL_01` | Indice composito di fragilità e sue componenti (Italia 2021=100) - livello comunale (Anni 2021 - 2023) | `COMP_FRA_IND_MUNICIPAL` |
| `DF_COMP_FRA_IND_MUNICIPAL_02` | Indice composito di fragilità e sue componenti (Italia 2021=100) - per singolo comune (Anni 2021 - 2023) | `COMP_FRA_IND_MUNICIPAL` |
| `DF_COMP_FRA_IND_MUNICIPAL_B2018_01` | Indice composito di fragilità e sue componenti (Italia 2018=100) - livello comunale (Anni 2018 - 2022) | `COMP_FRA_IND_MUNICIPAL` |
| `DF_COMP_FRA_IND_MUNICIPAL_B2018_02` | Indice composito di fragilità e sue componenti (Italia 2018=100) - per singolo comune (Anni 2018 - 2022) | `COMP_FRA_IND_MUNICIPAL` |

### SDDS Plus Indicators (`SDDS_PLUS_IT`): 11 dataflow

#### Real Sector

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `CPI` | Prezzi al consumo | `ECOFIN_DSD` |
| `EMP` | Occupazione | `ECOFIN_DSD` |
| `IND` | Indice della produzione industriale | `ECOFIN_DSD` |
| `NAG_08` | Conti nazionali - metodologia 2008 | `ECOFIN_DSD` |
| `PPI` | Prezzi alla produzione | `ECOFIN_DSD` |
| `UEM` | Disoccupazione | `ECOFIN_DSD` |
| `WOE` | Retribuzioni contrattuali | `ECOFIN_DSD` |

#### Financial Sector

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `FSI07` | Indicatori di solidità finanziaria | `ECOFIN_DSD` |

#### Fiscal Sector

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `GGO` | Operazioni del governo | `ECOFIN_DSD` |

#### External Sector

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `MET` | Commercio | `ECOFIN_DSD` |

#### Population

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `POP` | Popolazione | `ECOFIN_DSD` |

### Statistiche del commercio estero (`Z0870COE`): 7 dataflow

#### Statistiche del commercio estero - Portale

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_COECPA` | Classificazioni delle merci secondo le attività economiche (CPAteco 2007) e RPI | `VIRTUALDSD` |
| `DF_BULK_COECTCI` | Classificazione tipo del commercio internazionale (CTCI) | `VIRTUALDSD` |
| `DF_BULK_COEINDEXES` | Numeri indici | `VIRTUALDSD` |
| `DF_BULK_COENOTES` | Note sui dati e note metodologiche | `VIRTUALDSD` |
| `DF_BULK_COENST` | Nomenclatura uniforme delle merci per le statistiche dei trasporti (NST 2007) | `VIRTUALDSD` |
| `DF_BULK_COEPORTAL` | Statistiche del commercio estero - Home page del portale | `VIRTUALDSD` |
| `DF_BULK_COESH6` | Nomenclatura combinata (NC8) - sistema armonizzato (SH6) | `VIRTUALDSD` |

### Multiscopo Agricoltura 2024 (`Z1430AGR_MULTI`): 4 dataflow

#### Innovazione

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_AGRMULTI_INN_1` | Innovazione | `VIRTUALDSD` |

#### Gestione del rischio

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_AGRMULTI_RISK_1` | Gestione del rischio | `VIRTUALDSD` |

#### Sostenibilità

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_AGRMULTI_SUST_1` | Sostenibilità | `VIRTUALDSD` |

#### Risorse idriche

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `DF_BULK_AGRMULTI_WATER_1` | Risorse idriche | `VIRTUALDSD` |

## Dataflow non classificati

| Dataflow | Nome | Struttura (DSD) |
|---|---|---|
| `151_914_DF_DCCV_TAXDISOCCU1_YOUTH_1` | Giovani - Tasso di disoccupazione - Dati annuali e trimestrali | `DCCV_TAXDISOCCU1` |
| `152` | Inattivi | `DCCV_INATTIV1` |
| `152_913_DF_DCCV_TAXINATT1_YOUTH_1` | Giovani - Tasso di inattività - Dati annuali e trimestrali | `DCCV_TAXINATT1` |
| `172_931_DF_DCCV_NEET1_YOUTH_1` | Giovani - NEET Giovani non occupati e non in istruzione e formazione | `DCCV_NEET1` |
| `22_289_DF_DCIS_POPRES1_3` | Piemonte | `DCIS_POPRES1` |
| `83_63_DF_DCCV_AVQ_PERSONE__YOUTH_1` | Giovani - Cultura sport, salute e stili di vita | `DCCV_AVQ_PERSONE` |
| `92_504_NOTE_TIME` | test note time | `DCCN_ANA_NOTE` |
| `BULK_MS_VIDEO` | Le macchine della statistica 2016 | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ADIPW` | Dipendenti delle imprese (15vc) | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEBAS1` | Basilicata PROVA | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_ASIAUEOCC` | Occupazione nelle Imprese | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N01CB` | Risorse umane e risorse economiche | `VIRTUALDSD` |
| `DF_BULK_CEN2011_DICA_N03B` | Risorse economiche | `VIRTUALDSD` |
| `DF_BULK_COECLASS` | Classificazioni | `VIRTUALDSD` |
| `DF_BULK_CPO2011_CUBO_LOC_TEST` | Cubo_loc_TEST | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DCCV_OCCUP16` | prova dim16 | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DCCV_OCCUPATIT` | Occupati | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DCCV_OCCUP_15` | PROVA DIM15 | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DCSP_NIC1B2015` | NIC - Dati mensili dal 2016 | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DCSP_NICUNOBB2010` | NIC – Dati mensili dal 2011 | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_ABIT_PR_COM1` | Abitazioni occupate da persone residenti - Dati comunali | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_ALLOGGI_TEST` | Alloggi - TEST | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_CONDPROF_TEST` | Condizione professionale o non professionale della popolazione residente_TEST | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DICA_FAM_CARATT_TEST_NOTA` | Caratteristiche delle famiglie - test nota | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_POP_INFAMCONV_TEST` | ds pop in fam conv | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_SSA_TEST` | ds serie storiche alloggi | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_SSF_TEST` | ds serie storiche famiglie | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_SSP_TEST` | ds serie storiche popolazione | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_SS_TEST` | ds serie storiche | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_STRANIERI_TEST` | ds stranieri | `VIRTUALDSD` |
| `DF_BULK_CPO2011_DS_TEST_PUT` | ds test put | `VIRTUALDSD` |
| `DF_DIFF_REPORT` | Dataflow per la diffusione di report | `DSD_DIFF_REPORT` |
| `DF_TST` | Crops in Italy | `VIRTUALDSD` |
