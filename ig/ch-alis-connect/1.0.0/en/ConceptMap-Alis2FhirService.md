# ALIS Service to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS Service to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirService",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirService",
  "version" : "1.0.0",
  "name" : "Alis2FhirService",
  "title" : "ALIS Service to FHIR Mapping",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T06:45:51+00:00",
  "publisher" : "ALIS-Connect",
  "contact" : [{
    "name" : "ALIS-Connect",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.alis-connect.ch/"
    }]
  }],
  "description" : "Mapping of the ALIS Service logical model to the FHIR ChargeItem and Condition profiles.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Service",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem",
    "element" : [{
      "code" : "Service",
      "target" : [{
        "code" : "ChargeItem",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.serviceDate",
      "target" : [{
        "code" : "ChargeItem.occurrence[x]:occurrenceDateTime",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.sessionID",
      "target" : [{
        "code" : "ChargeItem.extension:SessionID",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.orderID",
      "target" : [{
        "code" : "ChargeItem.extension:OrderID",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.orderDate",
      "target" : [{
        "code" : "ChargeItem.extension:OrderDate",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.referrerID",
      "target" : [{
        "code" : "ChargeItem.costCenter.identifier.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.serviceType",
      "target" : [{
        "code" : "ChargeItem.code.coding.system",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.serviceItem",
      "target" : [{
        "code" : "ChargeItem.code.coding.code",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.form",
      "target" : [{
        "code" : "ChargeItem.extension:Form",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.enteredDateTime",
      "target" : [{
        "code" : "ChargeItem.enteredDate",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.providerID",
      "target" : [{
        "code" : "ChargeItem.performingOrganization.identifier.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.sectionCode",
      "target" : [{
        "code" : "ChargeItem.extension:SectionCode",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.enteredBy",
      "target" : [{
        "code" : "ChargeItem.enterer.display",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.itemNumber",
      "target" : [{
        "code" : "ChargeItem.extension:ItemNumber",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.refItemNumber",
      "target" : [{
        "code" : "ChargeItem.extension:RefItemNumber",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.quantity",
      "target" : [{
        "code" : "ChargeItem.quantity.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.tPValue",
      "target" : [{
        "code" : "ChargeItem.extension:TPValue",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.sessionSectionB",
      "target" : [{
        "code" : "ChargeItem.extension:SessionAnnexB",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.serviceAssignment",
      "target" : [{
        "code" : "ChargeItem.extension:ServiceAssignment",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.serviceItemErrorCode",
      "target" : [{
        "code" : "ChargeItem.extension:ServiceItemErrorCode",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.personV40",
      "target" : [{
        "code" : "ChargeItem.performer",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Service.parameterV40",
      "target" : [{
        "code" : "ChargeItem.extension:ParameterV40",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/Service",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-condition",
    "element" : [{
      "code" : "Service.diagnosis",
      "target" : [{
        "code" : "Condition",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
