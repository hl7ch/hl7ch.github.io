# ALIS ServiceAssignment to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS ServiceAssignment to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirServiceAssignment",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirServiceAssignment",
  "version" : "1.0.0",
  "name" : "Alis2FhirServiceAssignment",
  "title" : "ALIS ServiceAssignment to FHIR Mapping",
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
  "description" : "Mapping of the ALIS ServiceAssignment logical model to the FHIR ServiceAssignment extension (on ChargeItem).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ServiceAssignment",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-serviceassignment",
    "element" : [{
      "code" : "ServiceAssignment.orderingProviderID",
      "target" : [{
        "code" : "Extension.extension:OrderingProviderID.value[x]:valueIdentifier.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "ServiceAssignment.orderSectionCode",
      "target" : [{
        "code" : "Extension.extension:OrderSectionCode.value[x]:valueCoding",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "ServiceAssignment.orderDate",
      "target" : [{
        "code" : "Extension.extension:OrderDate.value[x]:valueDateTime",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "ServiceAssignment.followUpOrder",
      "target" : [{
        "code" : "Extension.extension:FollowUpOrder.value[x]:valueBoolean",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
