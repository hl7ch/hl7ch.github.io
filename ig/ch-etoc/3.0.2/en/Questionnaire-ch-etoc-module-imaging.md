# Module Questionnaire imaging - CH eTOC (R4) v3.0.2

## Questionnaire: Module Questionnaire Imaging 

*  [Tree view](#tabs-tree) 
*  [Sample Rendering](#tabs-sample) 
*  [Form Logic](#tabs-logic) 

### Test this Questionnaire

### Responses for this Questionnaire

There are currently no QuestionnaireResponse instances for this Questionnaire defined in this IG.



## Resource Content

```json
{
  "resourceType" : "Questionnaire",
  "id" : "ch-etoc-module-imaging",
  "extension" : [{
    "url" : "http://hl7.org/fhir/uv/sdc/StructureDefinition/sdc-questionnaire-assemble-expectation",
    "valueCode" : "assemble-child"
  }],
  "url" : "http://fhir.ch/ig/ch-etoc/Questionnaire/ch-etoc-module-imaging",
  "version" : "3.0.2",
  "name" : "ModuleQuestionnaireEtocImaging",
  "title" : "Module Questionnaire Imaging",
  "status" : "active",
  "date" : "2023-06-21",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "Juerg P. Bleuer",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch"
    }]
  }],
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "item" : [{
    "linkId" : "imaging.result",
    "definition" : "http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-servicerequest#ServiceRequest.supportingInfo",
    "text" : "Befunde aus der Bildgebung",
    "type" : "text"
  }]
}

```
