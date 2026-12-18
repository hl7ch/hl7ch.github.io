# Generate export document - CH VACD (R4) v7.0.0

## OperationDefinition: Generate export document 



## Resource Content

```json
{
  "resourceType" : "OperationDefinition",
  "id" : "ch-vacd-patient-export-operation",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-OperationDefinition.copyright",
    "valueMarkdown" : "CC0-1.0"
  }],
  "url" : "http://fhir.ch/ig/ch-vacd/OperationDefinition/ch-vacd-patient-export-operation",
  "version" : "7.0.0",
  "name" : "GeneratePatientExportDocument",
  "title" : "Generate export document",
  "status" : "active",
  "kind" : "operation",
  "date" : "2026-12-18T10:46:50+00:00",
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
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "Generate export document according to the selected export type",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "affectsState" : false,
  "code" : "export-document",
  "resource" : ["Patient"],
  "system" : false,
  "type" : false,
  "instance" : true,
  "parameter" : [{
    "name" : "type",
    "use" : "in",
    "min" : 1,
    "max" : "1",
    "type" : "Coding",
    "binding" : {
      "strength" : "extensible",
      "valueSet" : "http://fhir.ch/ig/ch-vacd/ValueSet/ch-vacd-patient-export-operation-vs"
    }
  },
  {
    "name" : "document",
    "use" : "out",
    "min" : 1,
    "max" : "1",
    "type" : "Bundle",
    "targetProfile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-document-vaccination-record",
    "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-recommendation-request-message"]
  }]
}

```
