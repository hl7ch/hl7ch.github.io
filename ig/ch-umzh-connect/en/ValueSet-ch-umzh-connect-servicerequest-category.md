# CH UMZH Connect ServiceRequest Category - CH UMZH Connect IG (R4) v1.0.0

## ValueSet: CH UMZH Connect ServiceRequest Category 

 **References** 

* [CH UMZH Connect ServiceRequest](StructureDefinition-ch-umzh-connect-servicerequest.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-umzh-connect-servicerequest-category",
  "url" : "http://fhir.ch/ig/ch-umzh-connect/ValueSet/ch-umzh-connect-servicerequest-category",
  "version" : "1.0.0",
  "name" : "ChUmzhConnectServiceRequestCategoryVS",
  "title" : "CH UMZH Connect ServiceRequest Category",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T09:32:44+00:00",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "Value set for ServiceRequest.category defining the type of service request.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "108252007",
        "display" : "Laboratory procedure (procedure)"
      },
      {
        "code" : "308461008",
        "display" : "Referral to radiology service (procedure)"
      },
      {
        "code" : "183545006",
        "display" : "Referral to orthopedic service (procedure)"
      },
      {
        "code" : "720006006",
        "display" : "Cancer care review (procedure)"
      }]
    }]
  }
}

```
