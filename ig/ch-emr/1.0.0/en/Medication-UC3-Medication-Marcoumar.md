# UC3-Medication-Marcoumar - CH EMR (R4) v1.0.0

## Example Medication: UC3-Medication-Marcoumar

Profile: [CH IPS Medication](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-medication.html)

**code**: Marcoumar 3 mg (Phenprocoumon)

**form**: Tablette

**amount**: 25 Tablette (Details: SNOMED CT code732936001 = 'Tablet')/1 Packung (Details: SNOMED CT code1681000175101 = 'Package - unit of product usage')



## Resource Content

```json
{
  "resourceType" : "Medication",
  "id" : "UC3-Medication-Marcoumar",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medication"]
  },
  "code" : {
    "coding" : [{
      "system" : "urn:oid:2.51.1.1",
      "code" : "7680193950011",
      "display" : "MARCOUMAR Tabl 3 mg Plast Fl 25 Stk"
    },
    {
      "system" : "http://www.whocc.no/atc",
      "code" : "B01AA04",
      "display" : "phenprocoumon"
    }],
    "text" : "Marcoumar 3 mg (Phenprocoumon)"
  },
  "form" : {
    "coding" : [{
      "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
      "code" : "10219000"
    }],
    "text" : "Tablette"
  },
  "amount" : {
    "numerator" : {
      "value" : 25,
      "unit" : "Tablette",
      "system" : "http://snomed.info/sct",
      "code" : "732936001"
    },
    "denominator" : {
      "value" : 1,
      "unit" : "Packung",
      "system" : "http://snomed.info/sct",
      "code" : "1681000175101"
    }
  }
}

```
