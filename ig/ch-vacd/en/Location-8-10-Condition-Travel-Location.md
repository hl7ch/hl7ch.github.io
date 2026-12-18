# 8.10 Travel Location (TravelInformation) - CH VACD (R4) v7.0.0

## Example Location: 8.10 Travel Location (TravelInformation)

Profile: [CH VACD Travel Location](StructureDefinition-ch-vacd-travel-location.md)

Panama Reise (UUID:373b5e89-5590-4216-8bce-78258ac8922e)

-------

| | |
| :--- | :--- |
| Status: | Active |
| Address: | PAN (temp) |



## Resource Content

```json
{
  "resourceType" : "Location",
  "id" : "8-10-Condition-Travel-Location",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-location"]
  },
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:373b5e89-5590-4216-8bce-78258ac8922e"
  }],
  "status" : "active",
  "name" : "Panama Reise",
  "address" : {
    "use" : "temp",
    "type" : "physical",
    "country" : "PAN",
    "_country" : {
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-codedString",
        "valueCoding" : {
          "system" : "urn:iso:std:iso:3166",
          "code" : "PAN",
          "display" : "Panama"
        }
      }]
    }
  }
}

```
