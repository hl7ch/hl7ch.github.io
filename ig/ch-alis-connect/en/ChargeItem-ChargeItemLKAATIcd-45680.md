# ALIS 5.1 FHIR ChargeItemLKAATIcd-45680 - CH ALIS Connect (R4) v1.0.0

## Example ChargeItem: ALIS 5.1 FHIR ChargeItemLKAATIcd-45680



## Resource Content

```json
{
  "resourceType" : "ChargeItem",
  "id" : "ChargeItemLKAATIcd-45680",
  "contained" : [{
    "resourceType" : "Patient",
    "id" : "pat",
    "identifier" : [{
      "type" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v2-0203",
          "code" : "MR"
        }]
      },
      "system" : "http://www.example.org/patienteniddomain",
      "value" : "102"
    }],
    "name" : [{
      "family" : "Tester",
      "given" : ["Paul"]
    }],
    "gender" : "male",
    "birthDate" : "1982-03-22"
  },
  {
    "resourceType" : "Encounter",
    "id" : "enc",
    "identifier" : [{
      "type" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v2-0203",
          "code" : "VN"
        }]
      },
      "system" : "http://www.example.org/fallnummerdomain",
      "value" : "987654"
    }],
    "status" : "finished",
    "class" : {
      "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
      "code" : "AMB",
      "display" : "ambulatory"
    },
    "subject" : {
      "reference" : "#pat"
    }
  }],
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-itemnumber",
    "valueString" : "45680"
  },
  {
    "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-refitemnumber",
    "valueString" : "45679"
  },
  {
    "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-sessionid",
    "valueString" : "1"
  },
  {
    "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-orderid",
    "valueString" : "20250305-1"
  },
  {
    "url" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-sectioncode",
    "valueCoding" : {
      "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/swiss-medical-specialties",
      "code" : "M850.04"
    }
  }],
  "status" : "billable",
  "code" : {
    "coding" : [{
      "system" : "http://forum-datenaustausch.ch/tariff/TMA",
      "code" : "GM.05.0020"
    }]
  },
  "subject" : {
    "reference" : "#pat"
  },
  "context" : {
    "reference" : "#enc"
  },
  "occurrenceDateTime" : "2024-04-05T09:00:00Z",
  "performer" : [{
    "function" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-persontyp",
        "code" : "ResponsiblePhysician"
      }]
    },
    "actor" : {
      "identifier" : {
        "system" : "urn:oid:2.51.1.3",
        "value" : "7653253256988"
      }
    }
  },
  {
    "function" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-persontyp",
        "code" : "ProvidingPhysician"
      }]
    },
    "actor" : {
      "identifier" : {
        "system" : "urn:oid:2.51.1.3",
        "value" : "7653253256988"
      }
    }
  }],
  "performingOrganization" : {
    "identifier" : {
      "system" : "http://www.example.org/organisationdomain",
      "value" : "2400"
    }
  },
  "costCenter" : {
    "identifier" : {
      "system" : "http://www.example.org/kostenstellendomain",
      "value" : "007"
    }
  },
  "quantity" : {
    "value" : 20
  },
  "enterer" : {
    "display" : "7653253256988"
  },
  "enteredDate" : "2025-03-05T10:05:36Z"
}

```
