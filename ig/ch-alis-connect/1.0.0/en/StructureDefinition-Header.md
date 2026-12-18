# CH ALIS Leistungsschnittstelle - Header - CH ALIS Connect (R4) v1.0.0

## Logical Model: CH ALIS Leistungsschnittstelle - Header 

**Usages:**

* This Logical Model is not used by any profiles in this Specification

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-alis-connect|current/StructureDefinition/StructureDefinition-Header.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-Header.csv), [Excel](../StructureDefinition-Header.xlsx) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "Header",
  "extension" : [{
    "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-namespace",
    "valueUri" : "noNamespace"
  }],
  "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Header",
  "version" : "1.0.0",
  "name" : "ChAlisLeistungsschnittstelleHeader",
  "title" : "CH ALIS Leistungsschnittstelle - Header",
  "status" : "active",
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "This logical model describes the Header of 'Leistungsschnittstelle ALIS Version 5.1', the root element of an ALIS XML file that carries the Visits.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "kind" : "logical",
  "abstract" : false,
  "type" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Header",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Base",
  "derivation" : "specialization",
  "differential" : {
    "element" : [{
      "id" : "Header",
      "path" : "Header",
      "short" : "CH ALIS Leistungsschnittstelle - Header",
      "definition" : "1, HeaderInformation"
    },
    {
      "id" : "Header.version",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "Version"
      }],
      "path" : "Header.version",
      "representation" : ["xmlAttr"],
      "short" : "Optional according to specification, and required according to XSD",
      "definition" : "1, Header-Attribut Version",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "decimal"
      }]
    },
    {
      "id" : "Header.noNamespaceSchemaLocation",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-namespace",
        "valueUri" : "http://www.w3.org/2001/XMLSchema-instance"
      }],
      "path" : "Header.noNamespaceSchemaLocation",
      "representation" : ["xmlAttr"],
      "short" : "xsi",
      "definition" : "xsi",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "string"
      }]
    },
    {
      "id" : "Header.receivingApplication",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "ReceivingApplication"
      }],
      "path" : "Header.receivingApplication",
      "short" : "1.1, Empfänger, Alphanum. (30), Text, 3 stufig",
      "definition" : "1.1, Empfänger, Alphanum. (30), Text, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.receivingFacility",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "ReceivingFacility"
      }],
      "path" : "Header.receivingFacility",
      "short" : "1.2, MandantenNr, Alphanum. (10), Mandantennummer des. Empfängers, 3 stufig",
      "definition" : "1.2, MandantenNr, Alphanum. (10), Mandantennummer des. Empfängers, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.receivingServiceCode",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "ReceivingServiceCode"
      }],
      "path" : "Header.receivingServiceCode",
      "short" : "1.3, Einrichtung, Alphanum. (30), Einrichtung des. Empfänger, 3 stufig",
      "definition" : "1.3, Einrichtung, Alphanum. (30), Einrichtung des. Empfänger, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.sendingApplication",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "SendingApplication"
      }],
      "path" : "Header.sendingApplication",
      "short" : "1.4, Sender, Alphanum. (30), Text, 3 stufig",
      "definition" : "1.4, Sender, Alphanum. (30), Text, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.sendingFacility",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "SendingFacility"
      }],
      "path" : "Header.sendingFacility",
      "short" : "1.5, MandantenNr, Alphanum. (10), Mandantennummer des Senders, 3 stufig",
      "definition" : "1.5, MandantenNr, Alphanum. (10), Mandantennummer des Senders, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.sendingServiceCode",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "SendingServiceCode"
      }],
      "path" : "Header.sendingServiceCode",
      "short" : "1.6, Einrichtung, Alphanum. (30), Einrichtung des Sender, 3 stufig",
      "definition" : "1.6, Einrichtung, Alphanum. (30), Einrichtung des Sender, 3 stufig",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.messageControlID",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "MessageControlID"
      }],
      "path" : "Header.messageControlID",
      "short" : "1.7, Auftrags-ID, Numerisch, z.B. Batch- oder Stapelnummer",
      "definition" : "1.7, Auftrags-ID, Numerisch, z.B. Batch- oder Stapelnummer",
      "min" : 1,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/UnsignedInt"
      }]
    },
    {
      "id" : "Header.headerErrorCode",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "HeaderErrorCode"
      }],
      "path" : "Header.headerErrorCode",
      "short" : "1.8, Fehlercode, Alphanum., Fehlertabelle bei unbekanntem Feldinhalt, inkorrekten Werten etc., Optional",
      "definition" : "1.8, Fehlercode, Alphanum., Fehlertabelle bei unbekanntem Feldinhalt, inkorrekten Werten etc., Optional",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.softwareReleaseNumber",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "SoftwareReleaseNumber"
      }],
      "path" : "Header.softwareReleaseNumber",
      "short" : "1.9, Version Standardschnittstelle des exportierendes Systems, Alphanum. (30), Version der betriebenen Software des Senders, Optional",
      "definition" : "1.9, Version Standardschnittstelle des exportierendes Systems, Alphanum. (30), Version der betriebenen Software des Senders, Optional",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Text"
      }]
    },
    {
      "id" : "Header.fileCreationDate",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "FileCreationDate"
      }],
      "path" : "Header.fileCreationDate",
      "short" : "1.10, Fileerstellungs-datum, Gem. XML-Standard datetime, Optional",
      "definition" : "1.10, Fileerstellungs-datum, Gem. XML-Standard datetime, Optional",
      "min" : 0,
      "max" : "1",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/DateTime"
      }]
    },
    {
      "id" : "Header.visit",
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/xml-name",
        "valueString" : "Visit"
      }],
      "path" : "Header.visit",
      "short" : "2, Patient",
      "definition" : "2, Patient",
      "min" : 0,
      "max" : "*",
      "type" : [{
        "code" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Visit"
      }]
    }]
  }
}

```
