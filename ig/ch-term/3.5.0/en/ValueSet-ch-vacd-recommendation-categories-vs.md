# CH VACD Recommendation Categories for Immunizations - CH Term (R4) v3.5.0

## ValueSet: CH VACD Recommendation Categories for Immunizations 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ch-vacd-recommendation-categories-vs) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-vacd-recommendation-categories-vs",
  "url" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-recommendation-categories-vs",
  "version" : "3.5.0",
  "name" : "SwissImmunizationRecommendationCategories",
  "title" : "CH VACD Recommendation Categories for Immunizations",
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
  "description" : "Immunization recommendation categories.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-recommendation-categories-cs",
      "concept" : [{
        "code" : "41501",
        "display" : "Empfohlene Basisimpfungen"
      },
      {
        "code" : "41502",
        "display" : "Empfohlene ergänzende Impfungen"
      },
      {
        "code" : "41503",
        "display" : "Empfohlene Impfungen für Risikogruppen"
      },
      {
        "code" : "41504",
        "display" : "Impfungen ohne Empfehlungen"
      }]
    }]
  }
}

```
