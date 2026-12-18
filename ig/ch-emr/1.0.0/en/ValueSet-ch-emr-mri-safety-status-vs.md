# CH EMR MRI Safety Status - CH EMR (R4) v1.0.0

## ValueSet: CH EMR MRI Safety Status 

 **References** 

* [CH Emergency Record Device](StructureDefinition-ch-emr-device.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-mri-safety-status-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-mri-safety-status-vs",
  "version" : "1.0.0",
  "name" : "ChEmrMriSafetyStatusVS",
  "title" : "CH EMR MRI Safety Status",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-05-26",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Permitted values for the MRI safety status of a device: the children of NCIt `C106044 |Magnetic Resonance Imaging Safety Labeling Information|`, i.e. the ASTM F2503 terms MR Safe, MR Conditional and MR Unsafe, and `C223361 |Safety in MRI Not Evaluated|` (FDA) for devices that have not been evaluated for safety in the MR environment. Codes from NCI Thesaurus (NCIt).",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://ncicb.nci.nih.gov/xml/owl/EVS/Thesaurus.owl",
      "concept" : [{
        "code" : "C106045",
        "display" : "Magnetic Resonance Safe"
      },
      {
        "code" : "C106046",
        "display" : "Magnetic Resonance Conditional"
      },
      {
        "code" : "C106047",
        "display" : "Magnetic Resonance Unsafe"
      },
      {
        "code" : "C223361",
        "display" : "Safety in MRI Not Evaluated"
      }]
    }]
  }
}

```
