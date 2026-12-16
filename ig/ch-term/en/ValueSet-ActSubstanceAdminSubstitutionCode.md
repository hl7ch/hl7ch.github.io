# ActSubstanceAdminSubstitutionCode - CH Term (R4) v3.5.0

## ValueSet: ActSubstanceAdminSubstitutionCode 

 **References** 

 Detailed information about the **current version** of this artifact, including cross-references to resources that use it, can be found [here](http://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-term%7Ccurrent/ValueSet/ActSubstanceAdminSubstitutionCode) via the XIG (Cross-IG) index for FHIR specifications. 

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ActSubstanceAdminSubstitutionCode",
  "url" : "http://fhir.ch/ig/ch-term/ValueSet/ActSubstanceAdminSubstitutionCode",
  "version" : "3.5.0",
  "name" : "ActSubstanceAdminSubstitutionCode",
  "title" : "ActSubstanceAdminSubstitutionCode",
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
  "description" : "ActSubstanceAdminSubstitutionCode",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/v3-substanceAdminSubstitution",
      "version" : "5.0.0",
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "_ActSubstanceAdminSubstitutionCode"
      }]
    }],
    "exclude" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/v3-substanceAdminSubstitution",
      "version" : "5.0.0",
      "concept" : [{
        "code" : "_ActSubstanceAdminSubstitutionCode"
      },
      {
        "code" : "N"
      }]
    }]
  }
}

```
