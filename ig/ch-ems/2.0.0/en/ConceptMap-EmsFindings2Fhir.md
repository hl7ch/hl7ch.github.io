# EMS Findings to FHIR Mapping - CH EMS (R4) v2.0.0

## ConceptMap: EMS Findings to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsFindings2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsFindings2Fhir",
  "version" : "2.0.0",
  "name" : "EmsFindings2Fhir",
  "title" : "EMS Findings to FHIR Mapping",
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
  "description" : "This map shows how the findings section from the EMS Protocol is represented using FHIR.",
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
      "code" : "EMSProtocol.findings",
      "target" : [{
        "code" : "Composition.section:findings",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.airway",
      "target" : [{
        "code" : "Composition.section:findings.section:airway",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.breathing",
      "target" : [{
        "code" : "Composition.section:findings.section:breathing",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation",
      "target" : [{
        "code" : "Composition.section:findings.section:circulation",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability",
      "target" : [{
        "code" : "Composition.section:findings.section:disability",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.exposure",
      "target" : [{
        "code" : "Composition.section:findings.section:exposure",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-airways",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.airway.respiratoryStatus",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-breathing",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.breathing.respiratoryFunction",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-cardiacarrest",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.cardiacArrest",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-heartrate",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.heartRate.rate",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.heartRate.arrhythmia",
      "target" : [{
        "code" : "Observation.interpretation:arrhythmia",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.heartRate.intensity",
      "target" : [{
        "code" : "Observation.interpretation:intensity",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.heartRate.measurementMethod",
      "target" : [{
        "code" : "Observation.method",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-bloodpressure",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.bloodPressure.systolic",
      "target" : [{
        "code" : "Observation.component.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.bloodPressure.diastolic",
      "target" : [{
        "code" : "Observation.component.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.bloodPressure.measurementMethod",
      "target" : [{
        "code" : "Observation.method",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.circulation.bloodPressure.bodySite",
      "target" : [{
        "code" : "Observation.bodySite",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-gcs",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.total",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.eyeOpening.score",
      "target" : [{
        "code" : "Observation.component:eyeOpening.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.eyeOpening.description",
      "target" : [{
        "code" : "Observation.component:eyeOpening.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.verbalResponse.score",
      "target" : [{
        "code" : "Observation.component:verbal.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.verbalResponse.description",
      "target" : [{
        "code" : "Observation.component:verbal.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.motorResponse.score",
      "target" : [{
        "code" : "Observation.component:motor.value[x].coding.extension:itemWeight",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.gcs.motorResponse.description",
      "target" : [{
        "code" : "Observation.component:motor.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-avpu",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.levelOfResponsiveness",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-pupilshape",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.pupilShape",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-pupilsize",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.pupilSize",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-stroke-fast",
    "element" : [{
      "code" : "EMSProtocol.findings.disability.fast.face",
      "target" : [{
        "code" : "Observation.component:face.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.fast.faceLaterality",
      "target" : [{
        "code" : "Observation.component:face.extension:laterality",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.fast.arm",
      "target" : [{
        "code" : "Observation.component:arm.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.fast.armLaterality",
      "target" : [{
        "code" : "Observation.component:arm.extension:laterality",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.fast.speech",
      "target" : [{
        "code" : "Observation.component:speech.value[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.disability.fast.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-heatexposure",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.exposure.heat",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-observation-coldexposure",
    "element" : [{
      "code" : "EMSProtocol.findings.time",
      "target" : [{
        "code" : "Observation.effective[x]",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.findings.exposure.cold",
      "target" : [{
        "code" : "Observation.value[x]",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
