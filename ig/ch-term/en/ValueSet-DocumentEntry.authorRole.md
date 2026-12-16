# DocumentEntry.authorRole - CH Term (R4) v3.5.0

## ValueSet: DocumentEntry.authorRole 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/DocumentEntry.authorRole) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "DocumentEntry.authorRole",
  "meta" : {
    "source" : "https://art-decor.org/fhir/ValueSet/2.16.756.5.30.1.127.3.10.1.1.3--20220624104420",
    "profile" : ["http://hl7.org/fhir/StructureDefinition/shareablevalueset"]
  },
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/resource-effectivePeriod",
    "valuePeriod" : {
      "start" : "2022-06-24T10:44:20+02:00"
    }
  }],
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/DocumentEntry.authorRole",
  "identifier" : [{
    "use" : "official",
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:oid:2.16.756.5.30.1.127.3.10.1.1.3"
  }],
  "version" : "3.5.0",
  "name" : "DocumentEntryAuthorRole",
  "title" : "DocumentEntry.authorRole",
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
  "description" : "Role of the author.       This code defines the role of the author of the document. This is a sub-attribute of epd_xds_author.",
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
      "system" : "urn:oid:2.16.756.5.30.1.127.3.10.6",
      "concept" : [{
        "code" : "PAT",
        "display" : "Patient",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Patient"
        },
        {
          "language" : "fr-CH",
          "value" : "Patient"
        },
        {
          "language" : "it-CH",
          "value" : "Paziente"
        },
        {
          "language" : "rm-CH",
          "value" : "Pazient"
        },
        {
          "language" : "en-US",
          "value" : "Patient"
        }]
      },
      {
        "code" : "HCP",
        "display" : "Healthcare professional",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Gesundheitsfachperson"
        },
        {
          "language" : "fr-CH",
          "value" : "Professionnel de la santé"
        },
        {
          "language" : "it-CH",
          "value" : "Professionista della salute"
        },
        {
          "language" : "rm-CH",
          "value" : "Persuna spezialisada dal sectur da sanadad"
        },
        {
          "language" : "en-US",
          "value" : "Healthcare professional"
        }]
      },
      {
        "code" : "ASS",
        "display" : "Assistant",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Hilfsperson"
        },
        {
          "language" : "fr-CH",
          "value" : "Auxiliaire"
        },
        {
          "language" : "it-CH",
          "value" : "Persona ausiliara"
        },
        {
          "language" : "rm-CH",
          "value" : "Persuna d'agid"
        },
        {
          "language" : "en-US",
          "value" : "Assistant"
        }]
      },
      {
        "code" : "REP",
        "display" : "Representative",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Stellvertretung"
        },
        {
          "language" : "fr-CH",
          "value" : "Représentant"
        },
        {
          "language" : "it-CH",
          "value" : "Rappresentante"
        },
        {
          "language" : "rm-CH",
          "value" : "Substituziun"
        },
        {
          "language" : "en-US",
          "value" : "Representative"
        }]
      },
      {
        "code" : "TCU",
        "display" : "Technical user",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Technischer Benutzer"
        },
        {
          "language" : "fr-CH",
          "value" : "Utilisateur technique"
        },
        {
          "language" : "it-CH",
          "value" : "Utente tecnico"
        },
        {
          "language" : "rm-CH",
          "value" : "Utilisader tecnic"
        },
        {
          "language" : "en-US",
          "value" : "Technical user"
        }]
      }]
    }]
  }
}

```
