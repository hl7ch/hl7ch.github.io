# ch-umzhconnectig-servicerequest-supportinginfo - CH UMZH Connect IG (R4) v1.0.0

## SearchParameter: ch-umzhconnectig-servicerequest-supportinginfo 



## Resource Content

```json
{
  "resourceType" : "SearchParameter",
  "id" : "ch-umzhconnectig-servicerequest-supportinginfo",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-SearchParameter.copyright",
    "valueMarkdown" : "CC0-1.0"
  }],
  "url" : "http://fhir.ch/ig/ch-umzh-connect/SearchParameter/ch-umzhconnectig-servicerequest-supportinginfo",
  "version" : "1.0.0",
  "name" : "ch-umzhconnectig-servicerequest-supportinginfo",
  "status" : "active",
  "date" : "2026-12-18T09:32:44+00:00",
  "publisher" : "UMZH Connect Team",
  "contact" : [{
    "name" : "UMZH Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://umzhconnect.ch/"
    }]
  }],
  "description" : "Custom search parameter for ServiceRequest.supportingInfo",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "code" : "supporting-info",
  "base" : ["ServiceRequest"],
  "type" : "reference",
  "expression" : "ServiceRequest.supportingInfo",
  "multipleAnd" : true
}

```
