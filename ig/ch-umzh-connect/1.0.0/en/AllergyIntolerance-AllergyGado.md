# AllergyGado - CH UMZH Connect IG (R4) v1.0.0

## Example AllergyIntolerance: AllergyGado

Profile: [CH eTOC Allergy Intolerance](http://fhir.ch/ig/ch-etoc/3.0.2/StructureDefinition-ch-etoc-allergyintolerance.html)

**clinicalStatus**: Active

**type**: Allergy

**category**: Medication

**code**: Komplexbildner-Allergie (Gadotersäure-Typ)

**patient**: [Petra Meier Female, DoB: 1992-03-26 ( Medical record number: P06543)](Patient-PetraMeier.md)



## Resource Content

```json
{
  "resourceType" : "AllergyIntolerance",
  "id" : "AllergyGado",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-etoc/StructureDefinition/ch-etoc-allergyintolerance"]
  },
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical",
      "code" : "active",
      "display" : "Active"
    }]
  },
  "type" : "allergy",
  "category" : ["medication"],
  "code" : {
    "text" : "Komplexbildner-Allergie (Gadotersäure-Typ)"
  },
  "patient" : {
    "reference" : "Patient/PetraMeier"
  }
}

```
