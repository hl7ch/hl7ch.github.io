# Body Site (lateralised) - CH EMR (R4) v1.0.0

## ValueSet: Body Site (lateralised) 

 **References** 

* [CH Emergency Record Device Use Statement](StructureDefinition-ch-emr-deviceusestatement.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-body-site-lateralised-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-body-site-lateralised-vs",
  "version" : "1.0.0",
  "name" : "ChEmrBodySiteLateralisedVS",
  "title" : "Body Site (lateralised)",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-10-12",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "SNOMED CT body structures usable as body site of an implant, where laterality is expressed by the code itself.\n\nThe value set contains all body structures (`<< 123037004 |Body structure|`) except those that have left and right sub-concepts. A body structure is excluded if it is a direct parent of a concept with the defining attribute `272741003 |Laterality|` = `7771000 |Left|` or `24028007 |Right|` and is not lateralised itself.\n\nThe value set therefore contains:\n\n* lateralised body structures, e.g. `287679003 |Left hip region structure|` and `287579007 |Right hip region structure|`, and\n* body structures without left and right sub-concepts, e.g. `80891009 |Heart structure|`.\n\nIt excludes the unlateralised parent of left and right sub-concepts, e.g. `29836001 |Hip region structure|`. Whether a body structure is excluded depends only on whether SNOMED CT has left and right sub-concepts for it, not on whether the structure itself is paired. Structures that are not paired but have a left and a right half in SNOMED CT are therefore excluded as well, e.g. `12921003 |Pelvic region|` (with `1204373005 |Structure of left half of pelvis|` and `1204374004 |Structure of right half of pelvis|`) and `661005 |Jaw region structure|` (with `1285408007 |Left jaw region structure|` and `1285409004 |Right jaw region structure|`).\n\nAs the binding in the CH EMR DeviceUseStatement is extensible, an excluded concept can still be used where the implant is not on one side or the side of the implant is not known.\n\nECL of the excluded concepts: `(>! (<< 123037004 : 272741003 = (7771000 OR 24028007))) MINUS (<< 123037004 : 272741003 = (7771000 OR 24028007))`.",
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
        "value" : "123037004"
      }]
    }],
    "exclude" : [{
      "system" : "http://snomed.info/sct",
      "filter" : [{
        "property" : "constraint",
        "op" : "=",
        "value" : "(>! (<< 123037004 |Body structure| : 272741003 |Laterality| = (7771000 |Left| OR 24028007 |Right|))) MINUS (<< 123037004 |Body structure| : 272741003 |Laterality| = (7771000 |Left| OR 24028007 |Right|))"
      }]
    }]
  }
}

```
