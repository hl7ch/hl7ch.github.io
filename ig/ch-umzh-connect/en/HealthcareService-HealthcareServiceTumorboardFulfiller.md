# HealthcareService Sarcoma Tumor Board Fulfiller - CH UMZH Connect IG (R4) v1.0.0

## Example HealthcareService: HealthcareService Sarcoma Tumor Board Fulfiller

Sarcoma Tumor Board (Cancer care review (procedure)) by http://registry.example.org/fhir/Organization/Fulfiller

-------

| | |
| :--- | :--- |
| Active: | true |
| Provided By: | [http://registry.example.org/fhir/Organization/Fulfiller](http://registry.example.org/fhir/Organization/Fulfiller) |
| Type: | Cancer care review (procedure) |



## Resource Content

```json
{
  "resourceType" : "HealthcareService",
  "id" : "HealthcareServiceTumorboardFulfiller",
  "active" : true,
  "providedBy" : {
    "reference" : "http://registry.example.org/fhir/Organization/Fulfiller"
  },
  "type" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "720006006",
      "display" : "Cancer care review (procedure)"
    }]
  }],
  "name" : "Sarcoma Tumor Board"
}

```
