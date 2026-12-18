# 11.3 AllergyIntolerance (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example AllergyIntolerance: 11.3 AllergyIntolerance (Recommendation Request/Response)

Profile: [CH VACD AllergyIntolerance](StructureDefinition-ch-vacd-allergyintolerances.md)

**identifier**: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/7.2.0/NamingSystem-uri.html)/urn:uuid:c6ebe781-e4b3-451e-82cf-ee68aa61904d

**clinicalStatus**: Active

**verificationStatus**: Confirmed

**code**: Allergy to egg protein (finding)

**patient**: [Monika Wegmueller Female, DoB: 1967-03-10 ( Medical record number: 12345678)](Patient-3-2-Patient.md)

**recordedDate**: 2004-07-11 00:00:00+0200

**recorder**: [Max Muster (urn:oid:2.51.1.3#GLN#7601013000013) at CDSS Requesting Org (urn:oid:2.51.1.3#GLN#7601023000119)](PractitionerRole-6-4-PractitionerRole.md)



## Resource Content

```json
{
  "resourceType" : "AllergyIntolerance",
  "id" : "11-3-AllergyIntolerance",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"]
  },
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:c6ebe781-e4b3-451e-82cf-ee68aa61904d"
  }],
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical",
      "code" : "active"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-verification",
      "code" : "confirmed",
      "display" : "Confirmed"
    }]
  },
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "213020009",
      "display" : "Allergy to egg protein (finding)"
    }]
  },
  "patient" : {
    "reference" : "Patient/3-2-Patient"
  },
  "recordedDate" : "2004-07-11T00:00:00+02:00",
  "recorder" : {
    "reference" : "PractitionerRole/6-4-PractitionerRole"
  }
}

```
