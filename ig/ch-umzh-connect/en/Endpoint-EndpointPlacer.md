# Endpoint Placer - CH UMZH Connect IG (R4) v1.0.0

## Example Endpoint: Endpoint Placer

Placer FHIR API (HL7 FHIR (Endpoint Connection Type#hl7-fhir-rest)): https://placer.example.org/fhir

-------

| | |
| :--- | :--- |
| Status: | Active |
| Address: | [https://placer.example.org/fhir](https://placer.example.org/fhir) |
| Connection Type: | [Endpoint Connection Type: hl7-fhir-rest](http://terminology.hl7.org/7.5.0/CodeSystem-endpoint-connection-type.html#endpoint-connection-type-hl7-fhir-rest)(HL7 FHIR) |
| Payload Type: | Any |
| Managed By: | [http://registry.example.org/fhir/Organization/Placer](http://registry.example.org/fhir/Organization/Placer) |



## Resource Content

```json
{
  "resourceType" : "Endpoint",
  "id" : "EndpointPlacer",
  "status" : "active",
  "connectionType" : {
    "system" : "http://terminology.hl7.org/CodeSystem/endpoint-connection-type",
    "code" : "hl7-fhir-rest"
  },
  "name" : "Placer FHIR API",
  "managingOrganization" : {
    "reference" : "http://registry.example.org/fhir/Organization/Placer"
  },
  "payloadType" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/endpoint-payload-type",
      "code" : "any"
    }]
  }],
  "address" : "https://placer.example.org/fhir"
}

```
