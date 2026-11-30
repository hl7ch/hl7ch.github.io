# CH ELM Results Lis Spec - CH ELM (R4) v1.16.0

## ValueSet: CH ELM Results Lis Spec 

 **References** 

This value set is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-elm-results-lis-spec",
  "url" : "http://fhir.ch/ig/ch-elm/ValueSet/ch-elm-results-lis-spec",
  "version" : "1.16.0",
  "name" : "ChElmResultsLisSpec",
  "title" : "CH ELM Results Lis Spec",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-11-30T10:22:50+00:00",
  "publisher" : "Federal Office of Public Health FOPH",
  "contact" : [{
    "name" : "Federal Office of Public Health FOPH",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.bag.admin.ch/bag/en/home/das-bag/kontakt-standort.html"
    }]
  }],
  "description" : "The \"CH ELM Results Lis Spec\" material group provides a curated set of codes representing specific materials. Each code within this group is selected to ensure consistency and accuracy for medical coding related to the primary LOINC codes. Clients using the \"CH ELM Results Lis Spec\" group should refer to the provided codes to ensure they capture and report material information correctly and consistently.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "119359002",
        "display" : "Bone marrow specimen (specimen)"
      },
      {
        "code" : "119332005",
        "display" : "Synovial fluid specimen (specimen)"
      },
      {
        "code" : "119300005",
        "display" : "Specimen from blood product (specimen)"
      },
      {
        "code" : "119297000",
        "display" : "Blood specimen (specimen)"
      },
      {
        "code" : "119395005",
        "display" : "Specimen from uterine cervix (specimen)"
      },
      {
        "code" : "258454002",
        "display" : "Dialysate specimen (specimen)"
      },
      {
        "code" : "119394009",
        "display" : "Specimen from vagina (specimen)"
      },
      {
        "code" : "258415003",
        "display" : "Biopsy specimen (specimen)"
      },
      {
        "code" : "430268003",
        "display" : "Specimen from bone (specimen)"
      },
      {
        "code" : "119340004",
        "display" : "Meconium specimen (specimen)"
      },
      {
        "code" : "258542004",
        "display" : "Heart valve specimen (specimen)"
      },
      {
        "code" : "119386002",
        "display" : "Specimen from prostate (specimen)"
      },
      {
        "code" : "122592007",
        "display" : "Acellular blood (serum or plasma) specimen (specimen)"
      },
      {
        "code" : "309502007",
        "display" : "Fetus specimen (specimen)"
      },
      {
        "code" : "119398007",
        "display" : "Specimen from brain (specimen)"
      },
      {
        "code" : "127479004",
        "display" : "Specimen from uterus (specimen)"
      },
      {
        "code" : "119373006",
        "display" : "Amniotic fluid specimen (specimen)"
      },
      {
        "code" : "258580003",
        "display" : "Whole blood specimen (specimen)"
      },
      {
        "code" : "119361006",
        "display" : "Plasma specimen (specimen)"
      },
      {
        "code" : "258589002",
        "display" : "Lymph node specimen (specimen)"
      },
      {
        "code" : "122556008",
        "display" : "Cord blood specimen (specimen)"
      },
      {
        "code" : "258450006",
        "display" : "Cerebrospinal fluid specimen (specimen)"
      },
      {
        "code" : "119371008",
        "display" : "Specimen from abscess (specimen)"
      },
      {
        "code" : "119396006",
        "display" : "Specimen from endometrium (specimen)"
      },
      {
        "code" : "309066003",
        "display" : "Skin biopsy specimen (specimen)"
      },
      {
        "code" : "168139001",
        "display" : "Peritoneal fluid specimen (specimen)"
      },
      {
        "code" : "119364003",
        "display" : "Serum specimen (specimen)"
      },
      {
        "code" : "418564007",
        "display" : "Pleural fluid specimen (specimen)"
      },
      {
        "code" : "122571007",
        "display" : "Pericardial fluid specimen (specimen)"
      },
      {
        "code" : "119378002",
        "display" : "Endocardial specimen (specimen)"
      },
      {
        "code" : "122736005",
        "display" : "Tissue specimen from placenta (specimen)"
      }]
    }]
  }
}

```
