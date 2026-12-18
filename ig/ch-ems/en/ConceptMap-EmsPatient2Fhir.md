# EMS Patient to FHIR Mapping - CH EMS (R4) v2.0.0

## ConceptMap: EMS Patient to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "EmsPatient2Fhir",
  "url" : "http://fhir.ch/ig/ch-ems/ConceptMap/EmsPatient2Fhir",
  "version" : "2.0.0",
  "name" : "EmsPatient2Fhir",
  "title" : "EMS Patient to FHIR Mapping",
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
  "description" : "This map shows how the patient section from the EMS Protocol is represented using FHIR.",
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
      "code" : "EMSProtocol.patient",
      "target" : [{
        "code" : "Composition.subject",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-patient",
    "element" : [{
      "code" : "EMSProtocol.patient.name",
      "target" : [{
        "code" : "Patient.name",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.name.firstName",
      "target" : [{
        "code" : "Patient.name.given",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.name.lastName",
      "target" : [{
        "code" : "Patient.name.family",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.placeOfOrigin",
      "target" : [{
        "code" : "Patient.extension:placeOfOrigin",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.citizenship",
      "target" : [{
        "code" : "Patient.extension:citizenship",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.birthDate",
      "target" : [{
        "code" : "Patient.birthDate",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.gender",
      "target" : [{
        "code" : "Patient.gender",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.insuranceCardNumber",
      "target" : [{
        "code" : "Patient.identifier:AHVN13",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.oasiNumber",
      "target" : [{
        "code" : "Patient.identifier:AHVN13",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.plsId",
      "target" : [{
        "code" : "Patient.identifier:LocalPid",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.identification",
      "target" : [{
        "code" : "Patient.extension:identification",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.identification.medium",
      "target" : [{
        "code" : "Patient.extension:identification.extension:medium",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.identification.source",
      "target" : [{
        "code" : "Patient.extension:identification.extension:source",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.address",
      "target" : [{
        "code" : "Patient.address",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.address.street",
      "target" : [{
        "code" : "Patient.address.line",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.address.zipCode",
      "target" : [{
        "code" : "Patient.address.postalCode",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.address.city",
      "target" : [{
        "code" : "Patient.address.city",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-servicerequest",
    "element" : [{
      "code" : "EMSProtocol.patient.insurance",
      "target" : [{
        "code" : "ServiceRequest.insurance",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-ems/StructureDefinition/logicalmodel-ems-protocol",
    "target" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-coverage",
    "element" : [{
      "code" : "EMSProtocol.patient.insurance",
      "target" : [{
        "code" : "Coverage.payor",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "EMSProtocol.patient.insuranceCardNumber",
      "target" : [{
        "code" : "Coverage.identifier:insuranceCardNumber",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
