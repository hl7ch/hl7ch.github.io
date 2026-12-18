# Location of Appointment - CH ORF (R4) v3.0.3

## Example Location: Location of Appointment

Profile: [CH ORF Location](StructureDefinition-ch-orf-location.md)

Appointment-Location

-------

| | |
| :--- | :--- |
| Address: | Seestrasse 133 Zürich 8000 Schweiz |
| Contact Detail | [+41 44 412 65 56](tel:+41444126556) |



## Resource Content

```json
{
  "resourceType" : "Location",
  "id" : "LocationOfAppointment",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-location"]
  },
  "name" : "Appointment-Location",
  "telecom" : [{
    "system" : "phone",
    "value" : "+41 44 412 65 56"
  }],
  "address" : {
    "line" : ["Seestrasse 133"],
    "city" : "Zürich",
    "postalCode" : "8000",
    "country" : "Schweiz"
  }
}

```
