# ALIS ParameterV40 to FHIR Mapping - CH ALIS Connect (R4) v1.0.0

## ConceptMap: ALIS ParameterV40 to FHIR Mapping 



## Resource Content

```json
{
  "resourceType" : "ConceptMap",
  "id" : "Alis2FhirParameterV40",
  "url" : "http://fhir.ch/ig/ch-alis-connect/ConceptMap/Alis2FhirParameterV40",
  "version" : "1.0.0",
  "name" : "Alis2FhirParameterV40",
  "title" : "ALIS ParameterV40 to FHIR Mapping",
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
  "description" : "Mapping of the ALIS ParameterV40 logical model to the FHIR ParameterV40 extension (on ChargeItem). Specific ParamTyp values (BMI, Billable, Amount, SLIndicationCode) are mapped to dedicated ChargeItem elements instead of the generic ParameterV40 extension.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "group" : [{
    "source" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ParameterV40",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-ext-parameterv40",
    "element" : [{
      "code" : "ParameterV40.paramTyp",
      "target" : [{
        "code" : "Extension.extension:ParamTyp.value[x]:valueCodeableConcept",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "ParameterV40.paramValue",
      "target" : [{
        "code" : "Extension.extension:ParamValue.value[x]:valueString",
        "equivalence" : "equivalent"
      }]
    }]
  },
  {
    "source" : "http://fhir.ch/ig/ch-alis-connect/CodeSystem/ch-alis-connect-paramtyp",
    "target" : "http://fhir.ch/ig/ch-alis-connect/StructureDefinition/ch-alis-connect-chargeitem",
    "element" : [{
      "code" : "BMI",
      "target" : [{
        "code" : "ChargeItem.supportingInformation",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Billable",
      "target" : [{
        "code" : "ChargeItem.status",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "Amount",
      "target" : [{
        "code" : "ChargeItem.priceOverride.value",
        "equivalence" : "equivalent"
      }]
    },
    {
      "code" : "SLIndicationCode",
      "target" : [{
        "code" : "ChargeItem.extension:SLIndicationCode",
        "equivalence" : "equivalent"
      }]
    }]
  }]
}

```
