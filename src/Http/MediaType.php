<?php

declare(strict_types=1);

namespace Istatrestapi\Http;

/**
 * Formati di risposta richiesti tramite l'header Accept (i casi *V2/*V3 sono per l'API v2).
 */
enum MediaType: string
{
    case StructureJson = 'application/vnd.sdmx.structure+json;version=1.0';
    case DataJson = 'application/vnd.sdmx.data+json;version=1.0';
    case DataCsv = 'application/vnd.sdmx.data+csv;version=1.0.0';
    case StructureXml = 'application/vnd.sdmx.structure+xml;version=2.1';
    case GenericDataXml = 'application/vnd.sdmx.genericdata+xml;version=2.1';
    case StructureJsonV2 = 'application/vnd.sdmx.structure+json;version=2.0.0';
    case DataJsonV2 = 'application/vnd.sdmx.data+json;version=2.0.0';
    case DataCsvV2 = 'application/vnd.sdmx.data+csv;version=2.0.0';
    case StructureXmlV3 = 'application/vnd.sdmx.structure+xml;version=3.0.0';
    case DataXmlV3 = 'application/vnd.sdmx.data+xml;version=3.0.0';
}
