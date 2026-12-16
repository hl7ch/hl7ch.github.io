# BFS Medizinische Statistik - 27 1.5.V02 - Entscheid für Austritt / Décision de sortie / Décisione dell’uscita VS - CH Term (R4) v3.5.0

## ValueSet: BFS Medizinische Statistik - 27 1.5.V02 - Entscheid für Austritt / Décision de sortie / Décisione dell’uscita VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/bfs-medstats-27-dischargedecision) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "bfs-medstats-27-dischargedecision",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/bfs-medstats-27-dischargedecision",
  "version" : "3.5.0",
  "name" : "BfsMedstats27Dischargedecision",
  "title" : "BFS Medizinische Statistik - 27 1.5.V02 - Entscheid für Austritt / Décision de sortie / Décisione dell’uscita VS",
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
  "description" : "BFS defines variables for medical statistic (german, french, italian) see [BFS](https://www.bfs.admin.ch/bfs/de/home/statistiken/kataloge-datenbanken/publikationen.assetdetail.7066232.html). Wer hat den Klinikaustritt veranlasst?",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/bfs-medstats-27-dischargedecision",
      "concept" : [{
        "code" : "1",
        "display" : "auf Initiative des Behandelnden",
        "designation" : [{
          "language" : "de-CH",
          "value" : "auf Initiative des Behandelnden"
        },
        {
          "language" : "fr-CH",
          "value" : "Sur l’initiative du traitant"
        },
        {
          "language" : "it-CH",
          "value" : "su iniziativa del curante"
        }]
      },
      {
        "code" : "2",
        "display" : "auf Initiative des Patienten (gegen Ansicht des Behandelnden)",
        "designation" : [{
          "language" : "de-CH",
          "value" : "auf Initiative des Patienten (gegen Ansicht des Behandelnden)"
        },
        {
          "language" : "fr-CH",
          "value" : "Sur l’initiative du patient (contre l’avis traitant)"
        },
        {
          "language" : "it-CH",
          "value" : "su iniziativa del paziente (contro il parere del curante)"
        }]
      },
      {
        "code" : "3",
        "display" : "auf Initiative einer Drittperson",
        "designation" : [{
          "language" : "de-CH",
          "value" : "auf Initiative einer Drittperson"
        },
        {
          "language" : "fr-CH",
          "value" : "Sur l’initiative d’une tierce personne"
        },
        {
          "language" : "it-CH",
          "value" : "su iniziativa di terzi"
        }]
      },
      {
        "code" : "4",
        "display" : "interner Übertritt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "interner Übertritt"
        },
        {
          "language" : "fr-CH",
          "value" : "Transfert interne"
        },
        {
          "language" : "it-CH",
          "value" : "trasferimento interno"
        }]
      },
      {
        "code" : "5",
        "display" : "gestorben",
        "designation" : [{
          "language" : "de-CH",
          "value" : "gestorben"
        },
        {
          "language" : "fr-CH",
          "value" : "Décédé"
        },
        {
          "language" : "it-CH",
          "value" : "decesso"
        }]
      },
      {
        "code" : "8",
        "display" : "andere",
        "designation" : [{
          "language" : "de-CH",
          "value" : "andere"
        },
        {
          "language" : "fr-CH",
          "value" : "Autre"
        },
        {
          "language" : "it-CH",
          "value" : "altro"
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
