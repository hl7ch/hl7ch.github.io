# BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe CS - CH Term (R4) v3.5.0

## CodeSystem: BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe CS 

This Code system is referenced in the definition of the following value sets:

* [BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe VS](ValueSet-bfs-medstats-21-encountertype.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "bfs-medstats-21-encountertype",
  "url" : "http://fhir.ch/ig/ch-core/CodeSystem/bfs-medstats-21-encountertype",
  "version" : "3.5.0",
  "name" : "BfsMedstats17Admitsource",
  "title" : "BFS Medizinische Statistik - 21 1.3.V02 - Klasse / Classe / Classe CS",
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
  "description" : "BFS defines variables for medical statistic (german, french, italian) see [BFS](https://www.bfs.admin.ch/bfs/de/home/statistiken/kataloge-datenbanken/publikationen.assetdetail.7066232.html). Im Rahmen des Spitalaufenthaltes belegte Liegeklasse, nicht die Versicherungskategorie. Bei Wechsel der Klasse ist die im Wesentlichen beanspruchte Klasse anzugeben.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "compositional" : false,
  "content" : "complete",
  "concept" : [{
    "code" : "1",
    "display" : "allgemein"
  },
  {
    "code" : "2",
    "display" : "halbprivat"
  },
  {
    "code" : "3",
    "display" : "privat"
  },
  {
    "code" : "9",
    "display" : "unbekannt"
  }]
}

```
