# UC3-Bundle-emr-LaraKeller - CH EMR (R4) v1.0.0

## Example Bundle: UC3-Bundle-emr-LaraKeller



## Resource Content

```json
{
  "resourceType" : "Bundle",
  "id" : "UC3-Bundle-emr-LaraKeller",
  "meta" : {
    "lastUpdated" : "2026-06-02T08:00:00+02:00",
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"]
  },
  "language" : "de-CH",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:33333333-aaaa-4333-8333-333333333333"
  },
  "type" : "document",
  "timestamp" : "2026-06-02T08:00:00+02:00",
  "entry" : [{
    "fullUrl" : "http://fhir.ch/ig/emr/Composition/UC3-Composition-emr-LaraKeller",
    "resource" : {
      "resourceType" : "Composition",
      "id" : "UC3-Composition-emr-LaraKeller",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"]
      },
      "language" : "de-CH",
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"de-CH\" lang=\"de-CH\"><a name=\"Composition_UC3-Composition-emr-LaraKeller\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Composition UC3-Composition-emr-LaraKeller</b></p><a name=\"UC3-Composition-emr-LaraKeller\"> </a><a name=\"hcUC3-Composition-emr-LaraKeller\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\">Language: de-CH</p><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-composition.html\">CH Emergency Record Composition</a></p></div><p><b>identifier</b>: <a href=\"http://terminology.hl7.org/7.1.0/NamingSystem-uri.html\" title=\"As defined by RFC 3986 (http://www.ietf.org/rfc/rfc3986.txt)(with many schemes defined in many RFCs). For OIDs and UUIDs, use the URN form (urn:oid:(note: lowercase) and urn:uuid:). See http://www.ietf.org/rfc/rfc3001.txt and http://www.ietf.org/rfc/rfc4122.txt \r\n\r\nThis oid is used as an identifier II.root to indicate the the extension is an absolute URI (technically, an IRI). Typically, this is used for OIDs and GUIDs. Note that when this OID is used with OIDs and GUIDs, the II.extension should start with urn:oid or urn:uuid: \r\n\r\nNote that this OID is created to aid with interconversion between CDA and FHIR - FHIR uses urn:ietf:rfc:3986 as equivalent to this OID. URIs as identifiers appear more commonly in FHIR.\r\n\r\nThis OID may also be used in CD.codeSystem.\">Uniform Resource Identifier (URI)</a>/urn:uuid:33333333-aaaa-4333-8333-333333333333</p><p><b>status</b>: Final</p><p><b>type</b>: <span title=\"Codes:{http://loinc.org 60591-5}\">Patient summary Document</span></p><p><b>date</b>: 2026-06-02 08:00:00+0200</p><p><b>author</b>: <a href=\"PractitionerRole-UC3-PractitionerRole-Hausarzt.html\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057): Arzt at Hausarztpraxis UC3 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000064)</a></p><p><b>title</b>: Elektronischer Notfallpass — Lara Keller</p><p><b>confidentiality</b>: normal</p></div>"
      },
      "identifier" : {
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:33333333-aaaa-4333-8333-333333333333"
      },
      "status" : "final",
      "type" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "60591-5"
        }]
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "date" : "2026-06-02T08:00:00+02:00",
      "author" : [{
        "reference" : "PractitionerRole/UC3-PractitionerRole-Hausarzt"
      }],
      "title" : "Elektronischer Notfallpass — Lara Keller",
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Margrit Keller (Mutter): +41 79 555 11 22</li></ul></div>"
        },
        "entry" : [{
          "reference" : "RelatedPerson/UC3-RelatedPerson-Mutter"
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Dr. med. UC3 Hausarzt</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
        },
        {
          "reference" : "PractitionerRole/UC3-PractitionerRole-Hausarzt"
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Marcoumar 3 mg (Phenprocoumon) — nach separater INR-gesteuerter Verordnung. Thromboembolieprophylaxe nach mechanischem Klappenersatz.</li><li>Ferinject 500 mg (Eisencarboxymaltose) — einmalige Infusion am 26.05.2026 wegen Eisenmangelanämie.</li></ul></div>"
        },
        "entry" : [{
          "reference" : "MedicationStatement/UC3-MedicationStatement-Marcoumar"
        },
        {
          "reference" : "MedicationStatement/UC3-MedicationStatement-Ferinject"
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine Impfungen dokumentiert.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "unavailable",
            "display" : "Information not available"
          }]
        }
      },
      {
        "title" : "Allergien oder Unverträglichkeiten",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "48765-2"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine Allergien bekannt.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "nilknown",
            "display" : "Nil Known"
          }]
        }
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine Risiken für Behandelnde bekannt.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "unavailable",
            "display" : "Information not available"
          }]
        }
      },
      {
        "title" : "Probleme und Diagnosen",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "11450-4"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>2024 Eisenmangelanämie</li><li>2008 Angeborener Herzfehler</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Condition/UC3-Condition-Eisenmangelanaemie"
        },
        {
          "reference" : "Condition/UC3-Condition-AngeborenerHerzfehler"
        }]
      },
      {
        "title" : "Patientenverfügungen und Ärztliche Notfallanordnung",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "42348-3"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine Patientenverfügung hinterlegt.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "unavailable",
            "display" : "Information not available"
          }]
        }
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine zusätzlichen Dokumente hinterlegt.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "unavailable",
            "display" : "Information not available"
          }]
        }
      },
      {
        "title" : "Resultate",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "30954-2"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>26.05.2026 Hämoglobin 90 g/L (tief; Referenzbereich 120–160 g/L)</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Observation/UC3-Observation-Haemoglobin"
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>2010 Aortenklappenprothese (mechanisch)</li></ul></div>"
        },
        "entry" : [{
          "reference" : "DeviceUseStatement/UC3-DeviceUseStatement-AorticValve"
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
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Keine Schwangerschaft bekannt.</p></div>"
        },
        "emptyReason" : {
          "coding" : [{
            "system" : "http://terminology.hl7.org/CodeSystem/list-empty-reason",
            "code" : "unavailable",
            "display" : "Information not available"
          }]
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Patient/UC3-Patient-LaraKeller",
    "resource" : {
      "resourceType" : "Patient",
      "id" : "UC3-Patient-LaraKeller",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Patient_UC3-Patient-LaraKeller\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Patient UC3-Patient-LaraKeller</b></p><a name=\"UC3-Patient-LaraKeller\"> </a><a name=\"hcUC3-Patient-LaraKeller\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-patient.html\">CH IPS Patient</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the Patient\">Contact Detail</td><td colspan=\"3\">Sonnenrain 7 Bern 3011 CH </td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Language spoken\">Language:</td><td colspan=\"3\"><span title=\"Codes:{urn:ietf:bcp:47 de}\">German</span> (preferred)</td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.16.756.5.30.1.123.100.1.1.1",
        "value" : "80756013333333333333"
      }],
      "name" : [{
        "use" : "official",
        "family" : "Keller",
        "given" : ["Lara"]
      }],
      "gender" : "female",
      "birthDate" : "1992-09-30",
      "address" : [{
        "line" : ["Sonnenrain 7"],
        "city" : "Bern",
        "postalCode" : "3011",
        "country" : "CH"
      }],
      "communication" : [{
        "language" : {
          "coding" : [{
            "system" : "urn:ietf:bcp:47",
            "code" : "de"
          }]
        },
        "preferred" : true
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/RelatedPerson/UC3-RelatedPerson-Mutter",
    "resource" : {
      "resourceType" : "RelatedPerson",
      "id" : "UC3-RelatedPerson-Mutter",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"RelatedPerson_UC3-RelatedPerson-Mutter\"> </a><p class=\"res-header-id\"><b>Generated Narrative: RelatedPerson UC3-RelatedPerson-Mutter</b></p><a name=\"UC3-RelatedPerson-Mutter\"> </a><a name=\"hcUC3-RelatedPerson-Mutter\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-relatedperson.html\">CH Emergency Record RelatedPerson</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Margrit Keller (official) - mother</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Record is active\">Active:</td><td>true</td><td style=\"background-color: #f3f5da\" title=\"Administrative gender\">Gender:</td><td>Female</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The patient this person is related to\">Patient:</td><td colspan=\"3\"><a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The nature of the relationship between the patient and the related person\">Relationship:</td><td colspan=\"3\"><span title=\"Codes:{http://terminology.hl7.org/CodeSystem/v3-RoleCode MTH}\">mother</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the Related Person\">Contact Detail</td><td colspan=\"3\"><a href=\"tel:+41795551122\">+41 79 555 11 22</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Language spoken\">Language:</td><td colspan=\"3\"><span title=\"Codes:{urn:ietf:bcp:47 de}\">German</span> (preferred)</td></tr></table></div>"
      },
      "active" : true,
      "patient" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "relationship" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v3-RoleCode",
          "code" : "MTH",
          "display" : "mother"
        }]
      }],
      "name" : [{
        "use" : "official",
        "family" : "Keller",
        "given" : ["Margrit"]
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 79 555 11 22",
        "use" : "mobile",
        "rank" : 1
      }],
      "gender" : "female",
      "communication" : [{
        "language" : {
          "coding" : [{
            "system" : "urn:ietf:bcp:47",
            "code" : "de"
          }]
        },
        "preferred" : true
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Practitioner/UC3-Practitioner-Hausarzt",
    "resource" : {
      "resourceType" : "Practitioner",
      "id" : "UC3-Practitioner-Hausarzt",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"]
      },
      "language" : "de-CH",
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"de-CH\" lang=\"de-CH\"><a name=\"Practitioner_UC3-Practitioner-Hausarzt\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Practitioner UC3-Practitioner-Hausarzt</b></p><a name=\"UC3-Practitioner-Hausarzt\"> </a><a name=\"hcUC3-Practitioner-Hausarzt\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\">Language: de-CH</p><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitioner.html\">CH IPS Practitioner</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Certification, licensure, or training pertaining to the provision of care\">Qualification:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 309343006}\">Arzt</span></td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601000000057"
      }],
      "name" : [{
        "use" : "official",
        "family" : "Hausarzt",
        "given" : ["UC3"],
        "prefix" : ["Dr. med."]
      }],
      "qualification" : [{
        "code" : {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "309343006"
          }],
          "text" : "Arzt"
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/PractitionerRole/UC3-PractitionerRole-Hausarzt",
    "resource" : {
      "resourceType" : "PractitionerRole",
      "id" : "UC3-PractitionerRole-Hausarzt",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"PractitionerRole_UC3-PractitionerRole-Hausarzt\"> </a><p class=\"res-header-id\"><b>Generated Narrative: PractitionerRole UC3-PractitionerRole-Hausarzt</b></p><a name=\"UC3-PractitionerRole-Hausarzt\"> </a><a name=\"hcUC3-PractitionerRole-Hausarzt\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html\">CH IPS PractitionerRole</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057): Arzt at Hausarztpraxis UC3 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000064)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Record is active\">Active:</td><td colspan=\"3\">true</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The practitioner who is able to provide the services in this role\">Practitioner:</td><td colspan=\"3\"><a href=\"Practitioner-UC3-Practitioner-Hausarzt.html\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057)</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The organization where the practitioner performs the roles\">Organization:</td><td colspan=\"3\"><a href=\"Organization-UC3-Organization-Hausarztpraxis.html\">Hausarztpraxis UC3 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000064)</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Roles which this practitioner is authorized to perform for the organization\">Role:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 309343006}\">Arzt</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The specialties of the practitioner in this role\">Specialty:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 419772000}\">Allgemeine Innere Medizin</span></td></tr></table></div>"
      },
      "active" : true,
      "practitioner" : {
        "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
      },
      "organization" : {
        "reference" : "Organization/UC3-Organization-Hausarztpraxis"
      },
      "code" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "309343006"
        }],
        "text" : "Arzt"
      }],
      "specialty" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "419772000"
        }],
        "text" : "Allgemeine Innere Medizin"
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Organization/UC3-Organization-Hausarztpraxis",
    "resource" : {
      "resourceType" : "Organization",
      "id" : "UC3-Organization-Hausarztpraxis",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Organization_UC3-Organization-Hausarztpraxis\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Organization UC3-Organization-Hausarztpraxis</b></p><a name=\"UC3-Organization-Hausarztpraxis\"> </a><a name=\"hcUC3-Organization-Hausarztpraxis\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-organization.html\">CH IPS Organization</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Hausarztpraxis UC3 (Allgemeine Innere Medizin) (urn:oid:2.51.1.3#GLN#7601000000064)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Record is active\">Active:</td><td colspan=\"3\">true</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The kind(s) of organization that this is\">Type:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 394802001}\">Allgemeine Innere Medizin</span></td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601000000064"
      }],
      "active" : true,
      "type" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "394802001"
        }],
        "text" : "Allgemeine Innere Medizin"
      }],
      "name" : "Hausarztpraxis UC3"
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Condition/UC3-Condition-Eisenmangelanaemie",
    "resource" : {
      "resourceType" : "Condition",
      "id" : "UC3-Condition-Eisenmangelanaemie",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Condition_UC3-Condition-Eisenmangelanaemie\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Condition UC3-Condition-Eisenmangelanaemie</b></p><a name=\"UC3-Condition-Eisenmangelanaemie\"> </a><a name=\"hcUC3-Condition-Eisenmangelanaemie\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html\">CH IPS Condition</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-ver-status confirmed}\">Confirmed</span></p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-category problem-list-item}\">Problem List Item</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 87522002}\">Iron deficiency anemia</span></p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>onset</b>: 2024</p><p><b>recordedDate</b>: 2024-01-01</p><p><b>recorder</b>: <a href=\"Practitioner-UC3-Practitioner-Hausarzt.html\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057)</a></p></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
          "code" : "confirmed"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
          "code" : "problem-list-item"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "87522002"
        }]
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "onsetDateTime" : "2024",
      "recordedDate" : "2024-01-01",
      "recorder" : {
        "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Condition/UC3-Condition-AngeborenerHerzfehler",
    "resource" : {
      "resourceType" : "Condition",
      "id" : "UC3-Condition-AngeborenerHerzfehler",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Condition_UC3-Condition-AngeborenerHerzfehler\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Condition UC3-Condition-AngeborenerHerzfehler</b></p><a name=\"UC3-Condition-AngeborenerHerzfehler\"> </a><a name=\"hcUC3-Condition-AngeborenerHerzfehler\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html\">CH IPS Condition</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-ver-status confirmed}\">Confirmed</span></p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-category problem-list-item}\">Problem List Item</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 13213009}\">Congenital heart disease</span></p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>onset</b>: 2008</p><p><b>recordedDate</b>: 2008-01-01</p></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
          "code" : "confirmed"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
          "code" : "problem-list-item"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "13213009"
        }]
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "onsetDateTime" : "2008",
      "recordedDate" : "2008-01-01"
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Medication/UC3-Medication-Marcoumar",
    "resource" : {
      "resourceType" : "Medication",
      "id" : "UC3-Medication-Marcoumar",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medication"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Medication_UC3-Medication-Marcoumar\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Medication UC3-Medication-Marcoumar</b></p><a name=\"UC3-Medication-Marcoumar\"> </a><a name=\"hcUC3-Medication-Marcoumar\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-medication.html\">CH IPS Medication</a></p></div><p><b>code</b>: <span title=\"Codes:{urn:oid:2.51.1.1 7680193950011}, {http://www.whocc.no/atc B01AA04}\">Marcoumar 3 mg (Phenprocoumon)</span></p><p><b>form</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 10219000}\">Tablette</span></p><p><b>amount</b>: 25 Tablette<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code732936001 = 'Tablet')</span>/1 Packung<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code1681000175101 = 'Package - unit of product usage')</span></p></div>"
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
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/MedicationStatement/UC3-MedicationStatement-Marcoumar",
    "resource" : {
      "resourceType" : "MedicationStatement",
      "id" : "UC3-MedicationStatement-Marcoumar",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"MedicationStatement_UC3-MedicationStatement-Marcoumar\"> </a><p class=\"res-header-id\"><b>Generated Narrative: MedicationStatement UC3-MedicationStatement-Marcoumar</b></p><a name=\"UC3-MedicationStatement-Marcoumar\"> </a><a name=\"hcUC3-MedicationStatement-Marcoumar\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-medicationstatement.html\">CH Emergency Record Medication Statement</a></p></div><p><b>status</b>: Active</p><p><b>medication</b>: <a href=\"Medication-UC3-Medication-Marcoumar.html\">Medication Marcoumar 3 mg (Phenprocoumon)</a></p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>effective</b>: 2010-04-01 --&gt; (ongoing)</p><p><b>reasonCode</b>: <span title=\"Codes:\">Thromboembolieprophylaxe nach mechanischem Klappenersatz</span></p><blockquote><p><b>dosage</b></p><p><b>sequence</b>: 1</p><p><b>text</b>: Dosierung gemäss separater INR-gesteuerter Verordnung.</p><p><b>timing</b>: Morning, Once</p><p><b>route</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 20053000}\">zum Einnehmen</span></p><h3>DoseAndRates</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>Dose[x]</b></td></tr><tr><td style=\"display: none\">*</td><td>1 Tablette<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code732936001 = 'Tablet')</span></td></tr></table></blockquote></div>"
      },
      "status" : "active",
      "medicationReference" : {
        "reference" : "Medication/UC3-Medication-Marcoumar"
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "effectivePeriod" : {
        "start" : "2010-04-01"
      },
      "reasonCode" : [{
        "text" : "Thromboembolieprophylaxe nach mechanischem Klappenersatz"
      }],
      "dosage" : [{
        "sequence" : 1,
        "text" : "Dosierung gemäss separater INR-gesteuerter Verordnung.",
        "timing" : {
          "repeat" : {
            "when" : ["MORN"]
          }
        },
        "route" : {
          "coding" : [{
            "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
            "code" : "20053000"
          }],
          "text" : "zum Einnehmen"
        },
        "doseAndRate" : [{
          "doseQuantity" : {
            "value" : 1,
            "unit" : "Tablette",
            "system" : "http://snomed.info/sct",
            "code" : "732936001"
          }
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Medication/UC3-Medication-Ferinject",
    "resource" : {
      "resourceType" : "Medication",
      "id" : "UC3-Medication-Ferinject",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medication"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Medication_UC3-Medication-Ferinject\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Medication UC3-Medication-Ferinject</b></p><a name=\"UC3-Medication-Ferinject\"> </a><a name=\"hcUC3-Medication-Ferinject\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-medication.html\">CH IPS Medication</a></p></div><p><b>code</b>: <span title=\"Codes:{urn:oid:2.51.1.1 7680578510045}, {http://www.whocc.no/atc B03AC}\">Ferinject 500 mg/10 ml (Eisencarboxymaltose)</span></p><p><b>form</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 13049000}\">Dispersion zur Injektion/Infusion</span></p><p><b>amount</b>: 10 milliliter<span style=\"background: LightGoldenRodYellow\"> (Details: UCUM  codemL = 'mL')</span>/1 Packung<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code1681000175101 = 'Package - unit of product usage')</span></p></div>"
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
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/MedicationStatement/UC3-MedicationStatement-Ferinject",
    "resource" : {
      "resourceType" : "MedicationStatement",
      "id" : "UC3-MedicationStatement-Ferinject",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"MedicationStatement_UC3-MedicationStatement-Ferinject\"> </a><p class=\"res-header-id\"><b>Generated Narrative: MedicationStatement UC3-MedicationStatement-Ferinject</b></p><a name=\"UC3-MedicationStatement-Ferinject\"> </a><a name=\"hcUC3-MedicationStatement-Ferinject\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-medicationstatement.html\">CH Emergency Record Medication Statement</a></p></div><p><b>status</b>: Completed</p><p><b>medication</b>: <a href=\"Medication-UC3-Medication-Ferinject.html\">Medication Ferinject 500 mg/10 ml (Eisencarboxymaltose)</a></p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>effective</b>: 2026-05-26</p><p><b>reasonReference</b>: <a href=\"Condition-UC3-Condition-Eisenmangelanaemie.html\">Condition Iron deficiency anemia</a></p><blockquote><p><b>dosage</b></p><p><b>text</b>: Einmalige Infusion von 500 mg intravenös.</p><p><b>route</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 20045000}\">intravenös</span></p><h3>DoseAndRates</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>Dose[x]</b></td></tr><tr><td style=\"display: none\">*</td><td>500 milligram<span style=\"background: LightGoldenRodYellow\"> (Details: UCUM  codemg = 'mg')</span></td></tr></table></blockquote></div>"
      },
      "status" : "completed",
      "medicationReference" : {
        "reference" : "Medication/UC3-Medication-Ferinject"
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "effectiveDateTime" : "2026-05-26",
      "reasonReference" : [{
        "reference" : "Condition/UC3-Condition-Eisenmangelanaemie"
      }],
      "dosage" : [{
        "text" : "Einmalige Infusion von 500 mg intravenös.",
        "route" : {
          "coding" : [{
            "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
            "code" : "20045000"
          }],
          "text" : "intravenös"
        },
        "doseAndRate" : [{
          "doseQuantity" : {
            "value" : 500,
            "unit" : "milligram",
            "system" : "http://unitsofmeasure.org",
            "code" : "mg"
          }
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Observation/UC3-Observation-Haemoglobin",
    "resource" : {
      "resourceType" : "Observation",
      "id" : "UC3-Observation-Haemoglobin",
      "meta" : {
        "profile" : ["http://hl7.org/fhir/uv/ips/StructureDefinition/Observation-results-laboratory-pathology-uv-ips"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Observation_UC3-Observation-Haemoglobin\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Observation UC3-Observation-Haemoglobin</b></p><a name=\"UC3-Observation-Haemoglobin\"> </a><a name=\"hcUC3-Observation-Haemoglobin\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://hl7.org/fhir/uv/ips/2.0.1/StructureDefinition-Observation-results-laboratory-pathology-uv-ips.html\">Observation Results - Laboratory/Pathology (IPS)</a></p></div><p><b>status</b>: Final</p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/observation-category laboratory}\">Laboratory</span></p><p><b>code</b>: <span title=\"Codes:{http://loinc.org 718-7}\">Hämoglobin</span></p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>effective</b>: 2026-05-26</p><p><b>performer</b>: <a href=\"Practitioner-UC3-Practitioner-Hausarzt.html\">UC3 Hausarzt (official) (urn:oid:2.51.1.3#GLN#7601000000057)</a></p><p><b>value</b>: 90 g/L<span style=\"background: LightGoldenRodYellow\"> (Details: UCUM  codeg/L = 'g/L')</span></p><p><b>interpretation</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation L}\">Low</span></p><h3>ReferenceRanges</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>Low</b></td><td><b>High</b></td></tr><tr><td style=\"display: none\">*</td><td>120 g/L<span style=\"background: LightGoldenRodYellow\"> (Details: UCUM  codeg/L = 'g/L')</span></td><td>160 g/L<span style=\"background: LightGoldenRodYellow\"> (Details: UCUM  codeg/L = 'g/L')</span></td></tr></table></div>"
      },
      "status" : "final",
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
          "code" : "laboratory"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "718-7",
          "display" : "Hemoglobin [Mass/volume] in Blood"
        }],
        "text" : "Hämoglobin"
      },
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "effectiveDateTime" : "2026-05-26",
      "performer" : [{
        "reference" : "Practitioner/UC3-Practitioner-Hausarzt"
      }],
      "valueQuantity" : {
        "value" : 90,
        "unit" : "g/L",
        "system" : "http://unitsofmeasure.org",
        "code" : "g/L"
      },
      "interpretation" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
          "code" : "L",
          "display" : "Low"
        }]
      }],
      "referenceRange" : [{
        "low" : {
          "value" : 120,
          "unit" : "g/L",
          "system" : "http://unitsofmeasure.org",
          "code" : "g/L"
        },
        "high" : {
          "value" : 160,
          "unit" : "g/L",
          "system" : "http://unitsofmeasure.org",
          "code" : "g/L"
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Device/UC3-Device-AorticValve",
    "resource" : {
      "resourceType" : "Device",
      "id" : "UC3-Device-AorticValve",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Device_UC3-Device-AorticValve\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Device UC3-Device-AorticValve</b></p><a name=\"UC3-Device-AorticValve\"> </a><a name=\"hcUC3-Device-AorticValve\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-device.html\">CH Emergency Record Device</a></p></div><h3>UdiCarriers</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>DeviceIdentifier</b></td><td><b>Issuer</b></td><td><b>Jurisdiction</b></td><td><b>CarrierHRF</b></td><td><b>EntryType</b></td></tr><tr><td style=\"display: none\">*</td><td>00845678902345</td><td><a href=\"NamingSystem-gs1-di.html\">GS1DeviceIdentifier</a></td><td><a href=\"NamingSystem-eu-ec-udi.html\">EuropeanCommissionUDI</a></td><td>(01)00845678902345(17)301231(10)AV2010A(21)LK2010AV001</td><td>Manual</td></tr></table><p><b>status</b>: Active</p><p><b>type</b>: <span title=\"Codes:{http://snomed.info/sct 84683006}\">Aortic valve prosthesis</span></p><p><b>patient</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>safety</b>: <span title=\"Codes:{http://ncicb.nci.nih.gov/xml/owl/EVS/Thesaurus.owl C106046}\">Magnetic Resonance Conditional</span></p></div>"
      },
      "udiCarrier" : [{
        "deviceIdentifier" : "00845678902345",
        "issuer" : "http://fhir.ch/ig/ch-emr/NamingSystem/gs1-di",
        "jurisdiction" : "http://fhir.ch/ig/ch-emr/NamingSystem/eu-ec-udi",
        "carrierHRF" : "(01)00845678902345(17)301231(10)AV2010A(21)LK2010AV001",
        "entryType" : "manual"
      }],
      "status" : "active",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "84683006"
        }]
      },
      "patient" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "safety" : [{
        "coding" : [{
          "system" : "http://ncicb.nci.nih.gov/xml/owl/EVS/Thesaurus.owl",
          "code" : "C106046",
          "display" : "Magnetic Resonance Conditional"
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/DeviceUseStatement/UC3-DeviceUseStatement-AorticValve",
    "resource" : {
      "resourceType" : "DeviceUseStatement",
      "id" : "UC3-DeviceUseStatement-AorticValve",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"DeviceUseStatement_UC3-DeviceUseStatement-AorticValve\"> </a><p class=\"res-header-id\"><b>Generated Narrative: DeviceUseStatement UC3-DeviceUseStatement-AorticValve</b></p><a name=\"UC3-DeviceUseStatement-AorticValve\"> </a><a name=\"hcUC3-DeviceUseStatement-AorticValve\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-deviceusestatement.html\">CH Emergency Record Device Use Statement</a></p></div><p><b>status</b>: Active</p><p><b>subject</b>: <a href=\"Patient-UC3-Patient-LaraKeller.html\">Lara Keller (official) Female, DoB: 1992-09-30 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756013333333333333)</a></p><p><b>timing</b>: 2010-04-15</p><p><b>recordedOn</b>: 2010-04-15</p><p><b>device</b>: <a href=\"Device-UC3-Device-AorticValve.html\">Device: status = active; type = Aortic valve prosthesis; safety = Magnetic Resonance Conditional</a></p><p><b>bodySite</b>: <span title=\"Codes:{http://snomed.info/sct 34202007}\">Aortic valve structure</span></p></div>"
      },
      "status" : "active",
      "subject" : {
        "reference" : "Patient/UC3-Patient-LaraKeller"
      },
      "timingDateTime" : "2010-04-15",
      "recordedOn" : "2010-04-15",
      "device" : {
        "reference" : "Device/UC3-Device-AorticValve"
      },
      "bodySite" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "34202007"
        }]
      }
    }
  }]
}

```
