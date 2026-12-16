# EprPurposeOfUse - CH Term (R4) v3.5.0

## ValueSet: EprPurposeOfUse 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/EprPurposeOfUse) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "EprPurposeOfUse",
  "meta" : {
    "source" : "https://art-decor.org/fhir/ValueSet/2.16.756.5.30.1.127.3.10.15.2--20230412152346",
    "profile" : ["http://hl7.org/fhir/StructureDefinition/shareablevalueset"]
  },
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2023-04-12T15:23:46+02:00"
    }
  }],
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/EprPurposeOfUse",
  "identifier" : [{
    "use" : "official",
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.756.5.30.1.127.3.10.15.2"
  }],
  "version" : "3.5.0",
  "name" : "EprPurposeOfUse",
  "title" : "EprPurposeOfUse",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-16T17:33:40+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "Purpose Of Use as per Annex 5 EPRO-FDHA, Extension 1.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "immutable" : false,
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "urn:oid:2.16.756.5.30.1.127.3.10.5",
      "concept" : [{
        "code" : "DICOM_AUTO",
        "display" : "Automatic upload of radiological contents",
        "designation" : [{
          "language" : "en-US",
          "value" : "Automatic upload of radiological contents"
        },
        {
          "language" : "de-CH",
          "value" : "Automatisches Hochladen von radiologischen Inhalten"
        },
        {
          "language" : "fr-CH",
          "value" : "Téléchargement automatique de contenus radiologiques"
        },
        {
          "language" : "it-CH",
          "value" : "Caricamento automatico del contenuto radiologico"
        },
        {
          "language" : "rm-CH",
          "value" : "Chargia automatica dal cuntegn radiologic"
        }]
      },
      {
        "code" : "EMER",
        "display" : "Emergency Access",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Notfallzugriff"
        },
        {
          "language" : "fr-CH",
          "value" : "Accès d’urgence"
        },
        {
          "language" : "it-CH",
          "value" : "Accesso di emergenza"
        },
        {
          "language" : "en-US",
          "value" : "Emergency Access"
        },
        {
          "language" : "rm-CH",
          "value" : "Access d'urgenza"
        }]
      },
      {
        "code" : "NORM",
        "display" : "Normal Access",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Normaler Zugriff"
        },
        {
          "language" : "fr-CH",
          "value" : "Accès normal"
        },
        {
          "language" : "it-CH",
          "value" : "Accesso normale"
        },
        {
          "language" : "en-US",
          "value" : "Normal Access"
        },
        {
          "language" : "rm-CH",
          "value" : "Access normal"
        }]
      },
      {
        "code" : "AUTO",
        "display" : "Automatic Upload",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Automatisches Hochladen"
        },
        {
          "language" : "fr-CH",
          "value" : "Téléchargement automatique"
        },
        {
          "language" : "it-CH",
          "value" : "Caricamento automatico"
        },
        {
          "language" : "en-US",
          "value" : "Automatic Upload"
        },
        {
          "language" : "rm-CH",
          "value" : "Chargia automatica"
        }]
      }]
    }]
  }
}

```
