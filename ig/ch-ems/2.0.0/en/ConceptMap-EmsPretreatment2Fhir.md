# EMS Pretreatment to FHIR Mapping - CH EMS (R4) v2.0.0

## ConceptMap: EMS Pretreatment to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsPretreatment2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsPretreatment2Fhir",
  "version" : "2.0.0",
  "name" : "EmsPretreatment2Fhir",
  "title" : "EMS Pretreatment to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:45:43+00:00",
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
  "description" : "This map shows how the pretreatment section from the EMS Protocol is represented using FHIR.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-composition",
    "element" : [{
      "code" : "EMSProtocol.pretreatment",
      "target" : [{
        "code" : "Composition.section:pretreatment",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-procedure-pretreatment",
    "element" : [{
      "code" : "EMSProtocol.pretreatment.type",
      "target" : [{
        "code" : "Procedure.code",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.pretreatment.performer",
      "target" : [{
        "code" : "Procedure.extension:performerQualification",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
