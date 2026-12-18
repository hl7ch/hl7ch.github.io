# EMS Handover to FHIR Mapping - CH EMS (R4) v2.0.1

## ConceptMap: EMS Handover to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsHandover2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsHandover2Fhir",
  "version" : "2.0.1",
  "name" : "EmsHandover2Fhir",
  "title" : "EMS Handover to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:51:14+00:00",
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
  "description" : "This map shows how the handover section from the EMS Protocol is represented using FHIR.",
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
      "code" : "EMSProtocol.handover",
      "target" : [{
        "code" : "Composition.section:handover",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-statuspriority",
    "element" : [{
      "code" : "EMSProtocol.handover.priority",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-conditionchange",
    "element" : [{
      "code" : "EMSProtocol.handover.conditionChange",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-naca",
    "element" : [{
      "code" : "EMSProtocol.handover.injurySeverity",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs",
    "element" : [{
      "code" : "EMSProtocol.handover.gcs.total",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.eyeOpening.score",
      "target" : [{
        "code" : "Observation.component:eyeOpening.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.eyeOpening.description",
      "target" : [{
        "code" : "Observation.component:eyeOpening.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.verbalResponse.score",
      "target" : [{
        "code" : "Observation.component:verbal.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.verbalResponse.description",
      "target" : [{
        "code" : "Observation.component:verbal.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.motorResponse.score",
      "target" : [{
        "code" : "Observation.component:motor.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.handover.gcs.motorResponse.description",
      "target" : [{
        "code" : "Observation.component:motor.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-organization",
    "element" : [{
      "code" : "EMSProtocol.handover.recipient.organisation",
      "target" : [{
        "code" : "Organization",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-practitioner",
    "element" : [{
      "code" : "EMSProtocol.handover.recipient.practitioner",
      "target" : [{
        "code" : "Practitioner",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
