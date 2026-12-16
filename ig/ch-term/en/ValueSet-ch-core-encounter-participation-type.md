# ChCoreEncounterParticipationType - CH Term (R4) v3.5.0

## ValueSet: ChCoreEncounterParticipationType 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ch-core-encounter-participation-type) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-core-encounter-participation-type",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/ch-core-encounter-participation-type",
  "version" : "3.5.0",
  "name" : "ChCoreEncounterParticipationType",
  "title" : "ChCoreEncounterParticipationType",
  "status" : "active",
  "experimental" : false,
  "date" : "2020-04-06",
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
  "description" : "This value set defines a set of codes that can be used to indicate how an individual participates in an encounter. In Switzerland the primary care physician is added to the extensible base ValueSet.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "valueSet" : ["http://hl7.org/fhir/ValueSet/encounter-participant-type"]
    },
    {
      "system" : "http://terminology.hl7.org/CodeSystem/v3-ParticipationFunction",
      "version" : "5.0.0",
      "concept" : [{
        "code" : "PCP",
        "display" : "primary care physician"
      }]
    }]
  }
}

```
