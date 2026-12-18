# Module Questionnaire Attachment - CH eTOC (R4) v3.0.2

## Questionnaire: Module Questionnaire Attachment 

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
  "id" : "ch-etoc-module-attachment",
  "extension" : [{
    "url" : "http://hl7.org/fhir/uv/sdc/StructureDefinition/sdc-questionnaire-assemble-expectation",
    "valueCode" : "assemble-child"
  }],
  "url" : "http://fhir.ch/ig/ch-etoc/Questionnaire/ch-etoc-module-attachment",
  "version" : "3.0.2",
  "name" : "ModuleQuestionnaireAttachment",
  "title" : "Module Questionnaire Attachment",
  "status" : "active",
  "date" : "2024-03-02",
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
    "linkId" : "attachedFile",
    "definition" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-documentreference#DocumentReference.content.attachment",
    "text" : "Datei",
    "type" : "attachment",
    "repeats" : true,
    "item" : [{
      "linkId" : "attachedFile.description",
      "definition" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-documentreference#DocumentReference.description",
      "text" : "Beschreibung",
      "type" : "string"
    }]
  }]
}

```
