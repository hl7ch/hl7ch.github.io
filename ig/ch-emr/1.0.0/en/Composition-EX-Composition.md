# EX-Composition - CH EMR (R4) v1.0.0

## Example Composition: EX-Composition



## Resource Content

```json
{
  "resourceType" : "Composition",
  "id" : "EX-Composition",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"]
  },
  "language" : "de-CH",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:7afc1e97-67f8-49a8-91f5-46af596d0609"
  },
  "status" : "final",
  "type" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "60591-5"
    }]
  },
  "subject" : {
    "reference" : "Patient/EX-Patient"
  },
  "date" : "2025-09-10T08:00:00+02:00",
  "author" : [{
    "reference" : "PractitionerRole/EX-PractitionerRole"
  }],
  "title" : "Elektronischer Notfallpass - Anna Schmidt",
  "confidentiality" : "N",
  "_confidentiality" : {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epr-confidentialitycode",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "17621005"
        }]
      }
    }]
  },
  "section" : [{
    "title" : "Notfallkontakte",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "56864-2"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Peter Schmidt (Ehemann) +41 44 321 65 87</p></div>"
    },
    "entry" : [{
      "reference" : "RelatedPerson/EX-RelatedPerson"
    }]
  },
  {
    "title" : "Behandelnde Gesundheitsfachperson",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "85847-2"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Dr. med. Sarah Huber - Gynecologist (GLN: 7601007922000)</p></div>"
    },
    "entry" : [{
      "reference" : "Practitioner/EX-Practitioner"
    }]
  },
  {
    "title" : "Medikation",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "10160-0"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Metformin 500mg 1-0-1</li></ul></div>"
    },
    "entry" : [{
      "reference" : "MedicationStatement/EX-MedicationStatement"
    }]
  },
  {
    "title" : "Impfungen",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11369-6"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>COVID-19: 12.09.2024</li></ul></div>"
    },
    "entry" : [{
      "reference" : "Immunization/EX-Immunization"
    }]
  },
  {
    "title" : "Allergien und Unverträglichkeiten",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "48765-2"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Kontrastmittelallergie</li></ul></div>"
    },
    "entry" : [{
      "reference" : "AllergyIntolerance/EX-AllergyIntolerance"
    }]
  },
  {
    "title" : "Problemliste",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11450-4"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Diabetes mellitus Typ 2</li></ul></div>"
    },
    "entry" : [{
      "reference" : "Condition/EX-Condition"
    }]
  },
  {
    "title" : "Patientenverfügung und Ärztliche Notfallanordnungen",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "42348-3"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Patientenverfügung:</p><ul><li>Patientenverfügung im Schlafzimmer</li><li>Reanimation: ja (gemäss Patientenverfügung)</li></ul></div>"
    },
    "entry" : [{
      "reference" : "DocumentReference/EX-AdvanceDirective"
    },
    {
      "reference" : "Consent/EX-Consent-Resuscitation"
    }]
  },
  {
    "title" : "Warnhinweise",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "104605-1"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Reanimationsstatus:</p><ul><li>For attempted cardiopulmonary resuscitation (gemäss Patientenverfügung)</li></ul><p>Risiken für Behandelnde:</p><ul><li>Viral hepatitis type B</li></ul></div>"
    },
    "entry" : [{
      "reference" : "Flag/EX-Resuscitation"
    },
    {
      "reference" : "Flag/EX-RiskToHealthcarePersonnel"
    }]
  },
  {
    "title" : "Andere Dokumente",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "55108-5"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Organspendeausweis: Organspendeausweis ist im Portemonnaie</li></ul></div>"
    },
    "entry" : [{
      "reference" : "DocumentReference/EX-DocumentReferences"
    }]
  },
  {
    "title" : "Implantate",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "46264-8"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Implantate:</p><ul><li>Herzschrittmacher</li></ul></div>"
    },
    "entry" : [{
      "reference" : "DeviceUseStatement/EX-DeviceUseStatement"
    }]
  },
  {
    "title" : "Schwangerschaft",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "10162-6"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Schwangerschaft:</p><ul><li>Ja</li></ul></div>"
    },
    "entry" : [{
      "reference" : "Observation/EX-Pregnancy"
    }]
  },
  {
    "title" : "Funktionsstatus",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "47420-5"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Demenz</li><li>Gehbehinderung</li></ul></div>"
    },
    "entry" : [{
      "reference" : "Condition/EX-Condition-CognitiveDisability"
    },
    {
      "reference" : "Condition/EX-Condition-PhysicalDisability"
    }]
  }]
}

```
