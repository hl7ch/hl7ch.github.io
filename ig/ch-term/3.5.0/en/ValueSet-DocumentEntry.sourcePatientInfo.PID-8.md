# DocumentEntry.sourcePatientInfo.PID-8 - CH Term (R4) v3.5.0

## ValueSet: DocumentEntry.sourcePatientInfo.PID-8 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/DocumentEntry.sourcePatientInfo.PID-8) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "DocumentEntry.sourcePatientInfo.PID-8",
  "meta" : {
    "source" : "https://art-decor.org/fhir/ValueSet/2.16.840.1.113883.4.642.3.1--20230522173837",
    "profile" : ["http://hl7.org/fhir/StructureDefinition/shareablevalueset"]
  },
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2023-05-22T17:38:37+02:00"
    }
  }],
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/DocumentEntry.sourcePatientInfo.PID-8",
  "identifier" : [{
    "use" : "official",
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.840.1.113883.4.642.3.1"
  }],
  "version" : "3.5.0",
  "name" : "DocumentEntrySourcePatientInfoPID8",
  "title" : "DocumentEntry.sourcePatientInfo.PID-8",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-16T17:24:27+00:00",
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
  "description" : "Patient’s gender as per Annex 3; EPRO-FDHA.",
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
      "system" : "http://hl7.org/fhir/administrative-gender",
      "concept" : [{
        "code" : "female",
        "display" : "Female",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Weiblich"
        },
        {
          "language" : "fr-CH",
          "value" : "Féminin"
        },
        {
          "language" : "it-CH",
          "value" : "Femminile"
        },
        {
          "language" : "en-US",
          "value" : "Female"
        },
        {
          "language" : "rm-CH",
          "value" : "Feminin"
        }]
      },
      {
        "code" : "male",
        "display" : "Male",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Männlich"
        },
        {
          "language" : "fr-CH",
          "value" : "Masculin"
        },
        {
          "language" : "it-CH",
          "value" : "Maschile"
        },
        {
          "language" : "en-US",
          "value" : "Male"
        },
        {
          "language" : "rm-CH",
          "value" : "Masculin"
        }]
      },
      {
        "code" : "other",
        "display" : "Other",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Anderes"
        },
        {
          "language" : "fr-CH",
          "value" : "Autre"
        },
        {
          "language" : "it-CH",
          "value" : "Altro"
        },
        {
          "language" : "en-US",
          "value" : "Other"
        },
        {
          "language" : "rm-CH",
          "value" : "Auter"
        }]
      },
      {
        "code" : "unknown",
        "display" : "Unknown",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Unbekannt"
        },
        {
          "language" : "fr-CH",
          "value" : "Inconnu"
        },
        {
          "language" : "it-CH",
          "value" : "Sconosciuto"
        },
        {
          "language" : "en-US",
          "value" : "Unknown"
        },
        {
          "language" : "rm-CH",
          "value" : "Nunenconuschent"
        }]
      }]
    }]
  }
}

```
