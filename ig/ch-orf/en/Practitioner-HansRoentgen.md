# Hans Röntgen - CH ORF (R4) v3.0.3

## Example Practitioner: Hans Röntgen

Profile: [CH Core Practitioner](http://fhir.ch/ig/ch-core/7.0.0/StructureDefinition-ch-core-practitioner.html)

Hans Röntgen (urn:oid:2.51.1.3#GLN#7601000201041)

-------

| | |
| :--- | :--- |
| Other Id: | [ZSR](http://fhir.ch/ig/ch-term/3.5.0/NamingSystem-zsr.html)/Y604801 |
| Contact Detail | * ph: 044 412 00 99
* [hans.roentgen@kantonsspital.ch](mailto:hans.roentgen@kantonsspital.ch)
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "HansRoentgen",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000201041"
  },
  {
    "system" : "urn:oid:2.16.756.5.30.1.123.100.2.1.1",
    "value" : "Y604801"
  }],
  "name" : [{
    "family" : "Röntgen",
    "given" : ["Hans"],
    "prefix" : ["Dr. med."],
    "_prefix" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-EN-qualifier",
        "valueCode" : "AC"
      }]
    }]
  }],
  "telecom" : [{
    "system" : "phone",
    "value" : "044 412 00 99"
  },
  {
    "system" : "email",
    "value" : "hans.roentgen@kantonsspital.ch"
  }]
}

```
