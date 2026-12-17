# ConsentProvisionCodeSearch - CH Core (R4) v7.0.0

## SearchParameter: ConsentProvisionCodeSearch 



## Resource Content

```json
{
  "resourceType" : "SearchParameter",
  "id" : "ConsentProvisionCodeSearch",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-SearchParameter.copyright",
    "valueMarkdown" : "CC0-1.0"
  }],
  "url" : "http://fhir.ch/ig/ch-core/SearchParameter/ConsentProvisionCodeSearch",
  "version" : "7.0.0",
  "name" : "ConsentProvisionCodeSearch",
  "status" : "active",
  "experimental" : false,
  "date" : "2025-05-14",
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
  "description" : "Enables the search for Consent.provision.code.coding",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "code" : "provision-code",
  "base" : ["Consent"],
  "type" : "token",
  "expression" : "Consent.provision.code",
  "target" : ["Consent"]
}

```
