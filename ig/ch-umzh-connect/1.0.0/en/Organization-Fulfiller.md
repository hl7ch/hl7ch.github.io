# Fulfiller Organization - CH UMZH Connect IG (R4) v1.0.0

## Example Organization: Fulfiller Organization

Profile: [CH Core Organization](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-organization.html)

Fulfiller (urn:oid:2.51.1.3#GLN#7601000618306)

-------

| | |
| :--- | :--- |
| Alias: | Fulfiller |
| Contact Detail | Zurich 8008 CH |
| Endpoint: | [http://registry.example.org/fhir/Endpoint/EndpointFulfiller](http://registry.example.org/fhir/Endpoint/EndpointFulfiller) |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "Fulfiller",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000618306"
  }],
  "name" : "Fulfiller",
  "alias" : ["Fulfiller"],
  "address" : [{
    "city" : "Zurich",
    "postalCode" : "8008",
    "country" : "CH"
  }],
  "endpoint" : [{
    "reference" : "http://registry.example.org/fhir/Endpoint/EndpointFulfiller"
  }]
}

```
