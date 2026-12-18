# UC3-Medication-Ferinject - CH EMR (R4) v1.0.0

## Example Medication: UC3-Medication-Ferinject

Profile: [CH IPS Medication](http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-medication.html)

**code**: Ferinject 500 mg/10 ml (Eisencarboxymaltose)

**form**: Dispersion zur Injektion/Infusion

**amount**: 10 milliliter (Details: UCUM codemL = 'mL')/1 Packung (Details: SNOMED CT code1681000175101 = 'Package - unit of product usage')



## Resource Content

```json
{
  "resourceType" : "Medication",
  "id" : "UC3-Medication-Ferinject",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medication"]
  },
  "code" : {
    "coding" : [{
      "system" : "urn:oid:2.51.1.1",
      "code" : "7680578510045",
      "display" : "FERINJECT Disp Inj/Inf 500 mg 10 ml 1 Flasche"
    },
    {
      "system" : "http://www.whocc.no/atc",
      "code" : "B03AC",
      "display" : "iron, parenteral preparations"
    }],
    "text" : "Ferinject 500 mg/10 ml (Eisencarboxymaltose)"
  },
  "form" : {
    "coding" : [{
      "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
      "code" : "13049000"
    }],
    "text" : "Dispersion zur Injektion/Infusion"
  },
  "amount" : {
    "numerator" : {
      "value" : 10,
      "unit" : "milliliter",
      "system" : "http://unitsofmeasure.org",
      "code" : "mL"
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
