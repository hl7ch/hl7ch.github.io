# 73Doc - CPE Genotyping Enterobacterales - CH ELM (R4) v1.16.0

## Example Bundle: 73Doc - CPE Genotyping Enterobacterales



## Resource Content

```json
{
  "resourceType" : "Bundle",
  "id" : "73Doc-CPE-Genotyping-Enterobacterales",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a73-000000000073"
  },
  "type" : "document",
  "timestamp" : "2026-01-17T12:00:00+02:00",
  "entry" : [{
    "fullUrl" : "http://test.fhir.ch/r4/Composition/73Comp-Genotyping-Enterobacterales",
    "resource" : {
      "resourceType" : "Composition",
      "id" : "73Comp-Genotyping-Enterobacterales",
      "language" : "de-CH",
      "identifier" : {
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a73-000000000073"
      },
      "status" : "final",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "version" : "http://snomed.info/sct/2011000195101",
          "code" : "4241000179101",
          "display" : "Laborbericht"
        },
        {
          "system" : "http://loinc.org",
          "code" : "11502-2",
          "display" : "Laboratory report"
        }]
      },
      "subject" : {
        "reference" : "Patient/73Pat"
      },
      "date" : "2026-01-17T12:00:00+02:00",
      "author" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "title" : "Laborbericht vom 17.1.2026",
      "section" : [{
        "title" : "Analyseergebnisse der CPE Resistenzbestimmung",
        "code" : {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "726528006",
            "display" : "Genotyping (qualifier value)"
          }]
        },
        "entry" : [{
          "reference" : "Observation/73Obs-Genotyping-Enterobacterales"
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/DiagnosticReport/73DR-Genotyping-Enterobacterales",
    "resource" : {
      "resourceType" : "DiagnosticReport",
      "id" : "73DR-Genotyping-Enterobacterales",
      "extension" : [{
        "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-DiagnosticReport.composition",
        "valueReference" : {
          "reference" : "Composition/73Comp-Genotyping-Enterobacterales"
        }
      }],
      "identifier" : [{
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a73-000000000073"
      }],
      "basedOn" : [{
        "reference" : "ServiceRequest/73SR-Genotyping-Enterobacterales"
      }],
      "status" : "final",
      "code" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "11502-2",
          "display" : "Laboratory report"
        }]
      },
      "subject" : {
        "reference" : "Patient/73Pat"
      },
      "performer" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "specimen" : [{
        "reference" : "Specimen/73Spec-Genotyping-Enterobacterales"
      }],
      "result" : [{
        "reference" : "Observation/73Obs-Genotyping-Enterobacterales"
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Patient/73Pat",
    "resource" : {
      "resourceType" : "Patient",
      "id" : "73Pat",
      "identifier" : [{
        "system" : "urn:oid:2.16.756.5.32",
        "value" : "7561234567897"
      }],
      "name" : [{
        "family" : "Lirena",
        "given" : ["Vostarel"]
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "077000000"
      }],
      "gender" : "female",
      "birthDate" : "1981-02-07",
      "address" : [{
        "use" : "home",
        "line" : ["Staginabet 2"],
        "_line" : [{
          "extension" : [{
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-ADXP-streetName",
            "valueString" : "Staginabet"
          },
          {
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-ADXP-houseNumber",
            "valueString" : "2"
          }]
        }],
        "city" : "Carouge",
        "state" : "GE",
        "postalCode" : "1227",
        "country" : "CH",
        "_country" : {
          "extension" : [{
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-codedString",
            "valueCoding" : {
              "system" : "urn:iso:std:iso:3166",
              "code" : "CH"
            }
          }]
        }
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Observation/73Obs-Genotyping-Enterobacterales",
    "resource" : {
      "resourceType" : "Observation",
      "id" : "73Obs-Genotyping-Enterobacterales",
      "status" : "final",
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
          "code" : "laboratory",
          "display" : "Laboratory"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "51281000087103",
          "display" : "Carbapenemase-producing Enterobacterales"
        }]
      },
      "subject" : {
        "reference" : "Patient/73Pat"
      },
      "effectiveDateTime" : "2026-01-17T14:20:00+02:00",
      "performer" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "specimen" : {
        "reference" : "Specimen/73Spec-Genotyping-Enterobacterales"
      },
      "component" : [{
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "85827-4",
            "display" : "Carbapenem resistance bla OXA-48-like gene [Presence] by Molecular method"
          }]
        },
        "dataAbsentReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/data-absent-reason",
            "code" : "not-applicable"
          }]
        },
        "interpretation" : [{
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
            "code" : "POS",
            "display" : "Positive"
          }]
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Specimen/73Spec-Genotyping-Enterobacterales",
    "resource" : {
      "resourceType" : "Specimen",
      "id" : "73Spec-Genotyping-Enterobacterales",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "258527002",
          "display" : "Anal swab (specimen)"
        }]
      },
      "subject" : {
        "reference" : "Patient/73Pat"
      },
      "collection" : {
        "collectedDateTime" : "2026-01-15T14:20:00+02:00"
      }
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/ServiceRequest/73SR-Genotyping-Enterobacterales",
    "resource" : {
      "resourceType" : "ServiceRequest",
      "id" : "73SR-Genotyping-Enterobacterales",
      "identifier" : [{
        "value" : "36500923675"
      }],
      "status" : "completed",
      "intent" : "order",
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "51281000087103",
          "display" : "Carbapenemase-producing Enterobacterales"
        }]
      },
      "subject" : {
        "reference" : "Patient/73Pat"
      },
      "requester" : {
        "reference" : "PractitionerRole/PR-PeterHauser"
      },
      "specimen" : [{
        "reference" : "Specimen/73Spec-Genotyping-Enterobacterales"
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Organization/1Org-Labor",
    "resource" : {
      "resourceType" : "Organization",
      "id" : "1Org-Labor",
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601002331470"
      }],
      "name" : "SanLab"
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/PractitionerRole/PR-PeterHauser",
    "resource" : {
      "resourceType" : "PractitionerRole",
      "id" : "PR-PeterHauser",
      "practitioner" : {
        "reference" : "Practitioner/Pract-PeterHauser"
      },
      "organization" : {
        "reference" : "Organization/Org-PeterHauser"
      }
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Practitioner/Pract-PeterHauser",
    "resource" : {
      "resourceType" : "Practitioner",
      "id" : "Pract-PeterHauser",
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601000000514"
      }],
      "name" : [{
        "family" : "Hauser",
        "given" : ["Peter"]
      }],
      "telecom" : [{
        "system" : "email",
        "value" : "peter.hauser@hauserpraxis.ch"
      },
      {
        "system" : "phone",
        "value" : "+41 79 222 33 44"
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Organization/Org-PeterHauser",
    "resource" : {
      "resourceType" : "Organization",
      "id" : "Org-PeterHauser",
      "identifier" : [{
        "system" : "urn:oid:2.16.756.5.45",
        "value" : "A74966168"
      }],
      "name" : "Praxis Dr. Hauser",
      "address" : [{
        "line" : ["Hauptstrasse 10"],
        "_line" : [{
          "extension" : [{
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-ADXP-streetName",
            "valueString" : "Hauptstrasse"
          },
          {
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-ADXP-houseNumber",
            "valueString" : "10"
          }]
        }],
        "city" : "Solothurn",
        "postalCode" : "4500"
      }]
    }
  }]
}

```
