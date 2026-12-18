# Risk to Healthcare Personnel - CH EMR (R4) v1.0.0

## ValueSet: Risk to Healthcare Personnel 

 **References** 

* [CH Emergency Record Risk to Healthcare Personnel](StructureDefinition-ch-emr-flag-risk-to-healthcare-personnel.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-risk-to-healthcare-personnel-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-risk-to-healthcare-personnel-vs",
  "version" : "1.0.0",
  "name" : "ChEmrRiskToHealthcarePersonnelVS",
  "title" : "Risk to Healthcare Personnel",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-06-01",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "SNOMED CT concepts that indicate a risk to healthcare personnel emanating from the patient.\nThe value set contains the risks to healthcare personnel defined in the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.15 'Risikofaktoren für Gesundheitsfachpersonen'), each with its descendants: Hepatitis B, Hepatitis C, HIV and multi-resistant bacteria.\nThe binding to Flag.code is extensible: other codes may be used where these concepts do not fit, for example a carrier state such as 432415000 |Carrier of methicillin resistant Staphylococcus aureus|.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "66071002"
      }]
    },
    {
      "system" : "http://snomed.info/sct",
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "50711007"
      }]
    },
    {
      "system" : "http://snomed.info/sct",
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "86406008"
      }]
    },
    {
      "system" : "http://snomed.info/sct",
      "filter" : [{
        "property" : "concept",
        "op" : "is-a",
        "value" : "409796004"
      }]
    }]
  }
}

```
