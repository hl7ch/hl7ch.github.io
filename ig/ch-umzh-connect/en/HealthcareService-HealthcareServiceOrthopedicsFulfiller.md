# HealthcareService Orthopedics Fulfiller - CH UMZH Connect IG (R4) v1.0.0

## Example HealthcareService: HealthcareService Orthopedics Fulfiller

Orthopedic Surgery (Referral to orthopedic service (procedure)) by http://registry.example.org/fhir/Organization/Fulfiller

-------

| | |
| :--- | :--- |
| Active: | true |
| Provided By: | [http://registry.example.org/fhir/Organization/Fulfiller](http://registry.example.org/fhir/Organization/Fulfiller) |
| Type: | Referral to orthopedic service (procedure) |



## Resource Content

```json
{
  "resourceType" : "HealthcareService",
  "id" : "HealthcareServiceOrthopedicsFulfiller",
  "active" : true,
  "providedBy" : {
    "reference" : "http://registry.example.org/fhir/Organization/Fulfiller"
  },
  "type" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "183545006",
      "display" : "Referral to orthopedic service (procedure)"
    }]
  }],
  "name" : "Orthopedic Surgery"
}

```
