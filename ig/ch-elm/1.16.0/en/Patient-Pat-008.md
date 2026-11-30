# Pat - AD - CH ELM (R4) v1.16.0

## Example Patient: Pat - AD



## Resource Content

```json
{
  "resourceType" : "Patient",
  "id" : "Pat-008",
  "identifier" : [{
    "system" : "urn:oid:2.16.756.5.32",
    "value" : "7561234567866"
  }],
  "name" : [{
    "family" : "D",
    "given" : ["A"]
  }],
  "gender" : "female",
  "birthDate" : "1981-02-07",
  "address" : [{
    "use" : "home",
    "city" : "Carouge",
    "state" : "GE",
    "postalCode" : "1227",
    "country" : "CH",
    "_country" : {
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-codedString",
        "valueCoding" : {
          "system" : "urn:iso:std:iso:3166",
          "code" : "CH"
        }
      }]
    }
  }]
}

```
