# 11.4 AllergyIntolerance (Recommendation Request/Response) - CH VACD (R4) v7.0.0

## Example AllergyIntolerance: 11.4 AllergyIntolerance (Recommendation Request/Response)

Profile: [CH VACD AllergyIntolerance](StructureDefinition-ch-vacd-allergyintolerances.md)

**identifier**: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/7.2.0/NamingSystem-uri.html)/urn:uuid:36b26038-a43e-4319-9c2e-0fdad5b8f06e

**clinicalStatus**: Active

**verificationStatus**: Confirmed

**code**: Atopic dermatitis (disorder)

**patient**: [Monika Wegmueller Female, DoB: 1967-03-10 ( Medical record number: 12345678)](Patient-3-2-Patient.md)

**recordedDate**: 1996-07-11 00:00:00+0200

**recorder**: [Max Muster (urn:oid:2.51.1.3#GLN#7601013000013) at CDSS Requesting Org (urn:oid:2.51.1.3#GLN#7601023000119)](PractitionerRole-6-4-PractitionerRole.md)



## Resource Content

```json
{
  "resourceType" : "AllergyIntolerance",
  "id" : "11-4-AllergyIntolerance",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-allergyintolerances"]
  },
  "identifier" : [{
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:36b26038-a43e-4319-9c2e-0fdad5b8f06e"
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
      "code" : "24079001",
      "display" : "Atopic dermatitis (disorder)"
    }]
  },
  "patient" : {
    "reference" : "Patient/3-2-Patient"
  },
  "recordedDate" : "1996-07-11T00:00:00+02:00",
  "recorder" : {
    "reference" : "PractitionerRole/6-4-PractitionerRole"
  }
}

```
