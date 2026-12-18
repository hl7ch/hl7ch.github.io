# EMS Diagnosis to FHIR Mapping - CH EMS (R4) v2.0.0

## ConceptMap: EMS Diagnosis to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsDiagnosis2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsDiagnosis2Fhir",
  "version" : "2.0.0",
  "name" : "EmsDiagnosis2Fhir",
  "title" : "EMS Diagnosis to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:51:20+00:00",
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
  "description" : "This map shows how the diagnosis section from the EMS Protocol is represented using FHIR.",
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
      "code" : "EMSProtocol.diagnosis",
      "target" : [{
        "code" : "Composition.section:diagnosis",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-diagnosis",
    "element" : [{
      "code" : "EMSProtocol.diagnosis.type",
      "target" : [{
        "code" : "Observation.code",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.author",
      "target" : [{
        "code" : "Observation.performer",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.ivrDiagnosis",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.bodyRegion",
      "target" : [{
        "code" : "Observation.bodySite",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.laterality",
      "target" : [{
        "code" : "Observation.bodySite.extension:laterality",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.icd10",
      "target" : [{
        "code" : "Observation.value[x].coding:icd10",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner",
    "element" : [{
      "code" : "EMSProtocol.diagnosis.author.name",
      "target" : [{
        "code" : "Practitioner.name",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.author.name.firstName",
      "target" : [{
        "code" : "Practitioner.name.given",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.author.name.lastName",
      "target" : [{
        "code" : "Practitioner.name.family",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.author.gln",
      "target" : [{
        "code" : "Practitioner.identifier:GLN",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.diagnosis.author.formation",
      "target" : [{
        "code" : "Practitioner.qualification.code",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
