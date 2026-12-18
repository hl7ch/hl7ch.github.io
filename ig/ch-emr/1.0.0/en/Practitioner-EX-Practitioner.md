# EX - Practitioner Dr. Sarah Huber - CH EMR (R4) v1.0.0

## Example Practitioner: EX - Practitioner Dr. Sarah Huber

Profile: [CH IPS Practitioner](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitioner.html)

Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)

-------

| | |
| :--- | :--- |
| Gender: | Female |
| Contact Detail | * [+41 61 265 25 25](tel:+41612652525)
* [s.huber@gynpraxis-basel.ch](mailto:s.huber@gynpraxis-basel.ch)
* Petersgraben 4 Basel 4051 CH 
 |
| Qualification: | Gynäkologie und Geburtshilfe* Valid Period: 2005-01-01 --> (ongoing)
* Issued By: Schweizerische Gesellschaft für Gynäkologie und Geburtshilfe (SGGG)
 |



## Resource Content

```json
{
  "resourceType" : "Practitioner",
  "id" : "EX-Practitioner",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601007922000"
  }],
  "name" : [{
    "use" : "official",
    "family" : "Huber",
    "given" : ["Sarah"],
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
    "value" : "+41 61 265 25 25",
    "use" : "work"
  },
  {
    "system" : "email",
    "value" : "s.huber@gynpraxis-basel.ch",
    "use" : "work"
  }],
  "address" : [{
    "line" : ["Petersgraben 4"],
    "city" : "Basel",
    "postalCode" : "4051",
    "country" : "CH"
  }],
  "gender" : "female",
  "qualification" : [{
    "code" : {
      "coding" : [{
        "system" : "http://snomed.info/sct",
        "code" : "394586005"
      }],
      "text" : "Gynäkologie und Geburtshilfe"
    },
    "period" : {
      "start" : "2005-01-01"
    },
    "issuer" : {
      "display" : "Schweizerische Gesellschaft für Gynäkologie und Geburtshilfe (SGGG)"
    }
  }]
}

```
