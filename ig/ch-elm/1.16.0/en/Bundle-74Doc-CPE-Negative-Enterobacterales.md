# 74Doc - CPE Negative Enterobacterales - CH ELM (R4) v1.16.0

## Example Bundle: 74Doc - CPE Negative Enterobacterales



## Resource Content

```json
{
  "resourceType" : "Bundle",
  "id" : "74Doc-CPE-Negative-Enterobacterales",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a74-000000000074"
  },
  "type" : "document",
  "timestamp" : "2026-01-17T12:00:00+02:00",
  "entry" : [{
    "fullUrl" : "http://test.fhir.ch/r4/Composition/74Comp-Negative-Enterobacterales",
    "resource" : {
      "resourceType" : "Composition",
      "id" : "74Comp-Negative-Enterobacterales",
      "language" : "de-CH",
      "identifier" : {
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a74-000000000074"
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
        "reference" : "Patient/74Pat"
      },
      "date" : "2026-01-17T12:00:00+02:00",
      "author" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "title" : "Laborbericht vom 17.1.2026",
      "section" : [{
        "title" : "Analyseergebnisse CPE",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "18725-2",
            "display" : "Microbiology studies (set)"
          }]
        },
        "entry" : [{
          "reference" : "Observation/74Obs-Negative-Enterobacterales"
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/DiagnosticReport/74DR-Negative-Enterobacterales",
    "resource" : {
      "resourceType" : "DiagnosticReport",
      "id" : "74DR-Negative-Enterobacterales",
      "extension" : [{
        "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-DiagnosticReport.composition",
        "valueReference" : {
          "reference" : "Composition/74Comp-Negative-Enterobacterales"
        }
      }],
      "identifier" : [{
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:3c7e2a10-5b8d-4f6e-9a74-000000000074"
      }],
      "basedOn" : [{
        "reference" : "ServiceRequest/74SR-Negative-Enterobacterales"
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
        "reference" : "Patient/74Pat"
      },
      "performer" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "specimen" : [{
        "reference" : "Specimen/74Spec-Negative-Enterobacterales"
      }],
      "result" : [{
        "reference" : "Observation/74Obs-Negative-Enterobacterales"
      }]
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Patient/74Pat",
    "resource" : {
      "resourceType" : "Patient",
      "id" : "74Pat",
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
    "fullUrl" : "http://test.fhir.ch/r4/Observation/74Obs-Negative-Enterobacterales",
    "resource" : {
      "resourceType" : "Observation",
      "id" : "74Obs-Negative-Enterobacterales",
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
        "reference" : "Patient/74Pat"
      },
      "effectiveDateTime" : "2026-01-17T14:20:00+02:00",
      "performer" : [{
        "reference" : "Organization/1Org-Labor"
      }],
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "260385009",
          "display" : "Negative"
        }]
      },
      "interpretation" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
          "code" : "NEG",
          "display" : "Negative"
        }]
      }],
      "specimen" : {
        "reference" : "Specimen/74Spec-Negative-Enterobacterales"
      }
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/Specimen/74Spec-Negative-Enterobacterales",
    "resource" : {
      "resourceType" : "Specimen",
      "id" : "74Spec-Negative-Enterobacterales",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "258527002",
          "display" : "Anal swab (specimen)"
        }]
      },
      "subject" : {
        "reference" : "Patient/74Pat"
      },
      "collection" : {
        "collectedDateTime" : "2026-01-15T14:20:00+02:00"
      }
    }
  },
  {
    "fullUrl" : "http://test.fhir.ch/r4/ServiceRequest/74SR-Negative-Enterobacterales",
    "resource" : {
      "resourceType" : "ServiceRequest",
      "id" : "74SR-Negative-Enterobacterales",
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
        "reference" : "Patient/74Pat"
      },
      "requester" : {
        "reference" : "PractitionerRole/PR-PeterHauser"
      },
      "specimen" : [{
        "reference" : "Specimen/74Spec-Negative-Enterobacterales"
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
