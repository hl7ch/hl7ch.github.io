# BFS Medizinische Statistik - 19 1.2.V04 - Einweisende Instanz / Décision d’envoi / Istanza ricoverante CS - CH Term (R4) v3.5.0

## CodeSystem: BFS Medizinische Statistik - 19 1.2.V04 - Einweisende Instanz / Décision d’envoi / Istanza ricoverante CS 

This Code system is referenced in the definition of the following value sets:

* [BFS Medizinische Statistik - 19 1.2.V04 - Einweisende Instanz / Décision d’envoi / Istanza ricoverante VS](ValueSet-bfs-medstats-19-admitrole.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "bfs-medstats-19-admitrole",
  "url" : "http://fhir.ch/ig/ch-core/CodeSystem/bfs-medstats-19-admitrole",
  "version" : "3.5.0",
  "name" : "BfsMedstats19Admitrole",
  "title" : "BFS Medizinische Statistik - 19 1.2.V04 - Einweisende Instanz / Décision d’envoi / Istanza ricoverante CS",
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
  "description" : "BFS defines variables for medical statistic (german, french, italian) see [BFS](https://www.bfs.admin.ch/bfs/de/home/statistiken/kataloge-datenbanken/publikationen.assetdetail.7066232.html). Wer hat die Initiative für die Klinikeinweisung ergriffen?",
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
    "display" : "selbst, Angehörige"
  },
  {
    "code" : "2",
    "display" : "Rettungsdienst (Ambulanz, Polizei)"
  },
  {
    "code" : "3",
    "display" : "Arzt"
  },
  {
    "code" : "4",
    "display" : "nichtmedizinischer Therapeut"
  },
  {
    "code" : "5",
    "display" : "sozialmedizinischer Dienst"
  },
  {
    "code" : "6",
    "display" : "Justizbehörden"
  },
  {
    "code" : "8",
    "display" : "andere"
  },
  {
    "code" : "9",
    "display" : "unbekannt"
  }]
}

```
