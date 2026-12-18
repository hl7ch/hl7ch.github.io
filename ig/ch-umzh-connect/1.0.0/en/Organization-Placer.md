# Placer Organization - CH UMZH Connect IG (R4) v1.0.0

## Example Organization: Placer Organization

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Placer (urn:oid:2.51.1.3#GLN#7601000201041)

-------

| | |
| :--- | :--- |
| Alias: | Placer |
| Contact Detail | Zürich 8091 CH |
| Endpoint: | [http://registry.example.org/fhir/Endpoint/EndpointPlacer](http://registry.example.org/fhir/Endpoint/EndpointPlacer) |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "Placer",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000201041"
  }],
  "name" : "Placer",
  "alias" : ["Placer"],
  "address" : [{
    "city" : "Zürich",
    "postalCode" : "8091",
    "country" : "CH"
  }],
  "endpoint" : [{
    "reference" : "http://registry.example.org/fhir/Endpoint/EndpointPlacer"
  }]
}

```
