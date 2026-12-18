# 8.10 Condition (TravelInformation) - CH VACD (R4) v7.0.0

## Example Condition: 8.10 Condition (TravelInformation)

Profile: [CH VACD Travel Information](StructureDefinition-ch-vacd-travel-information.md)

**identifier**: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/7.2.0/NamingSystem-uri.html)/urn:uuid:66794b4b-a850-4c50-bdba-445d194b069b

**code**: Traveling

**subject**: [Monika Wegmueller Female, DoB: 1967-03-10 ( Medical record number: 12345678)](Patient-3-2-Patient.md)

**onset**: 2026-04-11 00:00:00+0200 --> 2026-04-18 23:59:59+0200

### Evidences

| | |
| :--- | :--- |
| - | **Detail** |
| * | [Panama Reise (UUID:373b5e89-5590-4216-8bce-78258ac8922e)](Location-8-10-Condition-Travel-Location.md) |



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "8-10-Condition",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-information"]
  },
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:66794b4b-a850-4c50-bdba-445d194b069b"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "129018004",
      "display" : "Traveling"
    }]
  },
  "subject" : {
    "reference" : "Patient/3-2-Patient"
  },
  "onsetPeriod" : {
    "start" : "2026-04-11T00:00:00+02:00",
    "end" : "2026-04-18T23:59:59+02:00"
  },
  "evidence" : [{
    "detail" : [{
      "reference" : "Location/8-10-Condition-Travel-Location"
    }]
  }]
}

```
