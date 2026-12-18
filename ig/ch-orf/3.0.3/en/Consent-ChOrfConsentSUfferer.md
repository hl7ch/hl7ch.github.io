# Consent - CH ORF (R4) v3.0.3

## Example Consent: Consent

Profile: [CH ORF Consent](StructureDefinition-ch-orf-consent.md)

### Participants


This consent is made under the regulation .

The subject has given their consent.



## Resource Content

```json
{
  "resourceType" : "Consent",
  "id" : "ChOrfConsentSUfferer",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-consent"]
  },
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-consentcode",
    "valueCoding" : {
      "system" : "http://snomed.info/sct",
      "code" : "373068000",
      "display" : "Undetermined (qualifier value)"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-orf/StructureDefinition/ch-orf-consentnote",
    "valueString" : "Tochter wird die Spitexunterstützung beim nächsten Besuch thematisieren"
  }],
  "status" : "active",
  "scope" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/consentscope",
      "code" : "patient-privacy"
    }]
  },
  "category" : [{
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "59284-0"
    }]
  }],
  "policyRule" : {
    "extension" : [{
      "url" : "http://hl7.org/fhir/StructureDefinition/data-absent-reason",
      "valueCode" : "not-applicable"
    }]
  }
}

```
