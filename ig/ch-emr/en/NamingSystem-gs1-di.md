# GS1 Device Identifiers - CH EMR (R4) v1.0.0

## NamingSystem: GS1 Device Identifiers 



## Resource Content

```json
{
  "resourceType" : "NamingSystem",
  "id" : "gs1-di",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-NamingSystem.copyright",
    "valueMarkdown" : "CC0-1.0"
  },
  {
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-NamingSystem.url",
    "valueUri" : "http://fhir.ch/ig/ch-emr/NamingSystem/gs1-di"
  },
  {
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-NamingSystem.version",
    "valueString" : "1.0.0"
  }],
  "name" : "GS1DeviceIdentifier",
  "status" : "active",
  "kind" : "identifier",
  "date" : "2026-05-31",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "GS1 device identifier namespace recognised as a UDI issuer.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "uniqueId" : [{
    "type" : "uri",
    "value" : "http://fhir.ch/ig/ch-emr/NamingSystem/gs1-di",
    "preferred" : true
  }]
}

```
