# ISO 3166 country codes from the BFS list - CH Term (R4) v3.5.0

## ValueSet: ISO 3166 country codes from the BFS list 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/bfs-country-codes) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "bfs-country-codes",
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/bfs-country-codes",
  "version" : "3.5.0",
  "name" : "BfsCountryCodes",
  "title" : "ISO 3166 country codes from the BFS list",
  "status" : "active",
  "experimental" : false,
  "date" : "2024-05-22T00:00:00+00:00",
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
  "description" : "ISO 3166 alpha-2 and alpha-3 codes of the valid states and territories in the list of states and territories (Verzeichnis der Staaten und Gebiete) of the Swiss Federal Statistical Office (BFS), release of 22.05.2024 ([be-b-00.04-sg-01](https://statistik.admin.ch/de/asset/32028071)). Combines the BFS state codes and BFS territory codes value sets.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "valueSet" : ["http://fhir.ch/ig/ch-term/ValueSet/bfs-state-codes"]
    },
    {
      "valueSet" : ["http://fhir.ch/ig/ch-term/ValueSet/bfs-territory-codes"]
    }]
  }
}

```
