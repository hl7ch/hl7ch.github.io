# BFS Medizinische Statistik - 17 1.2.V02 - Aufenthaltsort vor dem Eintritt / Séjour avant l’admission / Luogo di soggiorno prima dell’ammissione VS - CH Term (R4) v3.5.0

## ValueSet: BFS Medizinische Statistik - 17 1.2.V02 - Aufenthaltsort vor dem Eintritt / Séjour avant l’admission / Luogo di soggiorno prima dell’ammissione VS 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/bfs-medstats-17-admitsource) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "bfs-medstats-17-admitsource",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/bfs-medstats-17-admitsource",
  "version" : "3.5.0",
  "name" : "BfsMedstats17Admitsource",
  "title" : "BFS Medizinische Statistik - 17 1.2.V02 - Aufenthaltsort vor dem Eintritt / Séjour avant l’admission / Luogo di soggiorno prima dell’ammissione VS",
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
  "description" : "BFS defines variables for medical statistic (german, french, italian) see [BFS](https://www.bfs.admin.ch/bfs/de/home/statistiken/kataloge-datenbanken/publikationen.assetdetail.7066232.html). Unmittelbarer Aufenthaltsort vor dem Eintritt. Wo befand sich BFS der Patient / die Patientin?",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-core/CodeSystem/bfs-medstats-17-admitsource",
      "concept" : [{
        "code" : "1",
        "display" : "Zuhause",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Zuhause"
        },
        {
          "language" : "fr-CH",
          "value" : "Domicile"
        },
        {
          "language" : "it-CH",
          "value" : "domicilio"
        }]
      },
      {
        "code" : "2",
        "display" : "Zuhause mit SPITEX Versorgung",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Zuhause mit SPITEX Versorgung"
        },
        {
          "language" : "fr-CH",
          "value" : "Domicile avec soins à domicile"
        },
        {
          "language" : "it-CH",
          "value" : "domicilio con assistenza SPITEX"
        }]
      },
      {
        "code" : "3",
        "display" : "Krankenheim, Pflegeheim",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Krankenheim, Pflegeheim"
        },
        {
          "language" : "fr-CH",
          "value" : "Etablissement de santé non hospitalier médicalisé"
        },
        {
          "language" : "it-CH",
          "value" : "casa di cura"
        }]
      },
      {
        "code" : "4",
        "display" : "Altersheim, andere sozialmed. Institutionen",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Altersheim, andere sozialmed. Institutionen"
        },
        {
          "language" : "fr-CH",
          "value" : "Etablissement de santé non hospitalier non médicalisé"
        },
        {
          "language" : "it-CH",
          "value" : "casa per anziani, altro istituto sanitario non ospedaliero"
        }]
      },
      {
        "code" : "5",
        "display" : "Psychiatrische Klinik, anderer Betrieb",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Psychiatrische Klinik, anderer Betrieb"
        },
        {
          "language" : "fr-CH",
          "value" : "Clinique psychiatrique, autre établissement"
        },
        {
          "language" : "it-CH",
          "value" : "clinica psichiatrica, altro istituto"
        }]
      },
      {
        "code" : "55",
        "display" : "Psychiatrische Abteilung/Klinik, gleicher Betrieb",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Psychiatrische Abteilung/Klinik, gleicher Betrieb"
        },
        {
          "language" : "fr-CH",
          "value" : "Division/clinique psychiatrique, même établissement"
        },
        {
          "language" : "it-CH",
          "value" : "reparto psichiatrico / clinica psichiatrica, stesso istituto"
        }]
      },
      {
        "code" : "6",
        "display" : "anderes Krankenhaus (Akutspital) oder Geburtshaus",
        "designation" : [{
          "language" : "de-CH",
          "value" : "anderes Krankenhaus (Akutspital) oder Geburtshaus"
        },
        {
          "language" : "fr-CH",
          "value" : "Autre hôpital (soins aigus) ou maison de naissance"
        },
        {
          "language" : "it-CH",
          "value" : "altro istituto ospedaliero (ospedale acuto) o casa per partorienti"
        }]
      },
      {
        "code" : "66",
        "display" : "Akutabteilung/-klinik, gleicher Betrieb",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Akutabteilung/-klinik, gleicher Betrieb"
        },
        {
          "language" : "fr-CH",
          "value" : "Division/Clinique de soins aigus, même établissement"
        },
        {
          "language" : "it-CH",
          "value" : "reparto acuto / ospedale acuto, stesso istituto"
        }]
      },
      {
        "code" : "7",
        "display" : "Strafvollzugsanstalt",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Strafvollzugsanstalt"
        },
        {
          "language" : "fr-CH",
          "value" : "Institution d’exécution des peines"
        },
        {
          "language" : "it-CH",
          "value" : "penitenziario"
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
        "code" : "83",
        "display" : "Rehabilitationsklinik, anderer Betrieb",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Rehabilitationsklinik, anderer Betrieb"
        },
        {
          "language" : "fr-CH",
          "value" : "Clinique de réadaptation, autre établissement"
        },
        {
          "language" : "it-CH",
          "value" : "clinica di riabilitazione, altro istituto"
        }]
      },
      {
        "code" : "84",
        "display" : "Rehabilitations- abteilung/-klinik, gleicher Betrieb",
        "designation" : [{
          "language" : "de-CH",
          "value" : "Rehabilitations- abteilung/-klinik, gleicher Betrieb"
        },
        {
          "language" : "fr-CH",
          "value" : "Division/clinique de réadaptation, même établissement"
        },
        {
          "language" : "it-CH",
          "value" : "reparto di riabilitazione / clinica di riabilitazione, stesso istituto"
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
