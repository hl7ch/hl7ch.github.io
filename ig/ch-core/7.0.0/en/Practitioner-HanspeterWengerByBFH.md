# Hanspeter Wenger by BFH - CH Core (R4) v7.0.0

## Example Practitioner: Hanspeter Wenger by BFH

Information Source: [https://www.bfh.ch/de/studium/bachelor/medizininformatik/](https://www.bfh.ch/de/studium/bachelor/medizininformatik/)

Profile: [CH Core Practitioner](StructureDefinition-ch-core-practitioner.md)

Hanspeter Wenger (urn:oid:2.51.1.3#GLN#7601000050717)

-------

| | | | |
| :--- | :--- | :--- | :--- |
| Gender: | Male | Date of Birth: | 1965-12-13 |
| Other Id: | [ZSR](http://fhir.ch/ig/ch-term/3.5.0/NamingSystem-zsr.html)/L248519 | | |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "HanspeterWengerByBFH",
  "meta" : {
    "source" : "https://www.bfh.ch/de/studium/bachelor/medizininformatik/",
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000050717"
  },
  {
    "system" : "urn:oid:2.16.756.5.30.1.123.100.2.1.1",
    "value" : "L248519"
  }],
  "name" : [{
    "family" : "Wenger",
    "given" : ["Hanspeter"],
    "prefix" : ["Herr", "Dr. med."],
    "_prefix" : [null,
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-EN-qualifier",
        "valueCode" : "AC"
      }]
    }]
  }],
  "gender" : "male",
  "birthDate" : "1965-12-13"
}

```
