# BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe VS - CH Term (R4) v3.5.0

## ValueSet: BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/bfs-medstats-21-encountertype) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "bfs-medstats-21-encountertype",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/bfs-medstats-21-encountertype",
  "version" : "3.5.0",
  "name" : "BfsMedstats21Encountertype",
  "title" : "BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe VS",
  "status" : "active",
  "experimental" : false,
  "date" : "2019-01-01",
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
  "description" : "BFS defines variables for medical statistic (german, french, italian) see [BFS](https://www.bfs.admin.ch/bfs/de/home/statistiken/kataloge-datenbanken/publikationen.assetdetail.7066232.html). Im Rahmen des Spitalaufenthaltes belegte Liegeklasse, nicht BFS die Versicherungskategorie. Bei Wechsel der Klasse ist die im Wesentlichen beanspruchte Klasse anzugeben.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/bfs-medstats-21-encountertype",
      "concept" : [{
        "code" : "1",
        "display" : "allgemein",
        "designation" : [{
          "language" : "de-CH",
          "value" : "allgemein"
        },
        {
          "language" : "fr-CH",
          "value" : "Chambre commune"
        },
        {
          "language" : "it-CH",
          "value" : "comune"
        }]
      },
      {
        "code" : "2",
        "display" : "halbprivat",
        "designation" : [{
          "language" : "de-CH",
          "value" : "halbprivat"
        },
        {
          "language" : "fr-CH",
          "value" : "Semi-privé"
        },
        {
          "language" : "it-CH",
          "value" : "semiprivata"
        }]
      },
      {
        "code" : "3",
        "display" : "privat",
        "designation" : [{
          "language" : "de-CH",
          "value" : "privat"
        },
        {
          "language" : "fr-CH",
          "value" : "Privé"
        },
        {
          "language" : "it-CH",
          "value" : "privata"
        }]
      },
      {
        "code" : "9",
        "display" : "unbekannt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "unbekannt"
        },
        {
          "language" : "fr-CH",
          "value" : "Inconnu"
        },
        {
          "language" : "it-CH",
          "value" : "sconosciuto"
        }]
      }]
    }]
  }
}

```
