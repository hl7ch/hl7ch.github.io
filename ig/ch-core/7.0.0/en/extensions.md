# Extensions - CH Core (R4) v7.0.0

## Extensions

* [Entry Resource Cross References](StructureDefinition-ch-core-ext-entry-resource-cross-references.md) 
Extension to make a reference beween resources as entries in i.e. document bundles. 

* [Place of Birth according to eCH-0011](StructureDefinition-ch-core-patient-ech-11-placeofbirth.md) 
The registered place of birth of the patient. 

* [Place of Origin according to eCH-0011](StructureDefinition-ch-core-patient-ech-11-placeoforigin.md) 
The place of origin of the patient. 

* [Substitution](StructureDefinition-ch-emed-ext-substitution.md) 
This extension is used to indicate whether the medication can be substituted for this patient, i.e. whether it is allowed. (For a prescription, MedicationRequest.substitution is used to record whether a substitution is allowed or not. When dispensing, a performed substitution is recorded in MedicationDispense.substitution.) 

* [Treatment Reason](StructureDefinition-ch-emed-ext-treatmentreason.md) 
Extension to represent the treatment reason 

* [If an encounter is caused by an accident](StructureDefinition-ch-ext-accident.md) 
Extension to define an encounter that is caused by an accident and at which time the accident happened 

* [Author of the content](StructureDefinition-ch-ext-author.md) 
Extension to reference the person (and her/his organization) who is responsible for the content (e.g. an author of an eMedication document or a recorder of an immunization). This extension is used to differentiate on entry level between the author of the content (represented with this extension) and the author of the medical decision or the performer of an event (represented e.g. with Resource.performer/informationSource). 

* [BFS Extension Medical Statistic: Admit Role for Encounter](StructureDefinition-ch-ext-bfs-ms-admitrole.md) 
BFS Extension Admit Role for Encounter 

* [BFS Extension Medical Statistic: Discharge Décision for Encounter](StructureDefinition-ch-ext-bfs-ms-dischargedecision.md) 
BFS Extension Discharge Décision for Encounter 

* [BFS Extension Medical Statistic: Discharge Destination for Encounter](StructureDefinition-ch-ext-bfs-ms-dischargedestination.md) 
BFS Extension Discharge Destination for Encounter 

* [BFS Extension Medical Statistic: Encounter Type (Class) for Encounter](StructureDefinition-ch-ext-bfs-ms-encountertype.md) 
BFS Extension Encounter Type (Class) for Encounter 

* [Biller](StructureDefinition-ch-ext-biller.md) 
Extension to reference the biller in the case of a professional service or product provided. 

* [Address Line Type](StructureDefinition-ch-ext-ech-10-linetype.md) 
eCH-0010: Extension to define line types for addresses 

* [First Name](StructureDefinition-ch-ext-ech-11-firstname.md) 
eCH-0011: Extension to define first name type 

* [Marital Data - Separation Type](StructureDefinition-ch-ext-ech-11-maritaldata-separation.md) 
eCH-0011: Extension to define the separation type. For married but separated persons and for persons in a registered partnership but living separately. 

* [Name](StructureDefinition-ch-ext-ech-11-name.md) 
eCH-0011: Extension to define name type 

* [eCH-0046 Email Category](StructureDefinition-ch-ext-ech-46-emailcategory.md) 
Extension to define the e-mail category according to eCH-0046 

* [eCH-0046 Internet Category](StructureDefinition-ch-ext-ech-46-internetcategory.md) 
Extension to define the internet category according to eCH-0046 

* [eCH-0046 Phone Category](StructureDefinition-ch-ext-ech-46-phonecategory.md) 
Extension to define the phone category according to eCH-0046 

* [eCH-0007 Municipality Id – BFS Gemeindenummer](StructureDefinition-ch-ext-ech-7-municipalityid.md) 
eCH-0007: Extension to define a BFS Number for a municipality 

* [Encounter, Suspected Readmission](StructureDefinition-ch-ext-encounter-susp-readmission.md) 
Encounter Extension for suspected readmission 

* [Indication Code](StructureDefinition-ch-ext-epl-regulated-authorization-limitation-indication-code.md) 
Indication Code, as defined by the [FOPH list of healthcare benefits](https://fhir.ch/ig/ch-epl/index.html) to be conveyed when referring to prescription/dispense/billing of medicinal products subject to a price model as defined by the FOPH. 
**Background:** This extension was introduced in CH Core because the indication code of the FOPH Specialities List (SL) has to be conveyed in billing and medication workflows: 
* **Billing:** The XML standard [generalInvoice 5.0](https://www.forum-datenaustausch.ch/xml-standards/rechnung) of Forum Datenaustausch conveys the SL indication code for drug records (tariff type 402) as `xtra_service` with the token `SLIndication` (e.g. `SLIndication='21316.01'`), see the documentation [generalInvoiceRequest500.chm](https://www.forum-datenaustausch.ch/download_file/a9603080-9f90-49c2-ad0d-f1f48f410f12/412) (chapter xtra_service). [CH ALIS Connect](https://fhir.ch/ig/ch-alis-connect/) maps the ALIS parameter `SLIndicationCode` to this extension in its [ChargeItem profile](https://fhir.ch/ig/ch-alis-connect/StructureDefinition-ch-alis-connect-chargeitem.html), so that the code can be conveyed from the clinical system to the invoice.
 
**Regulation:** Since 1 July 2026 the indication code has to be stated on every prescription and invoice in the ambulatory sector for medicinal products subject to a price model (mark "MP" in the SL). From 1 January 2027 insurers may return invoices without the indication code. For medicinal products without a price model, and for DRG case flat rates and supplementary remunerations, the indication code is recommended but optional. See the FOPH [circular of 19 February 2026](https://www.bag.admin.ch/dam/fr/sd-web/PtwrsnPGN-1j/Circulaire%20de%20l%27OFSP%20sur%20la%20transmission%20du%20code%20d%27indication%20du%2019%20f%C3%A9vrier%202026.pdf) and [information letter of 9 July 2026](https://www.bag.admin.ch/dam/fr/sd-web/jSVgsQjjcLZY/Lettre%20d%60information%20sur%20la%20transmission%20du%20code%20d%E2%80%99indication%20du%209%20juillet%202026.pdf), legal basis Art. 42 para. 3 KVG and Art. 59 para. 1 KVV. 
**Usage:** The extension is optional in the CH Core profiles, derived implementation guides (e.g. CH ALIS Connect) define where it is required to fulfil the regulation above. 
**Code list:** The indication codes are assigned and maintained by the FOPH as part of the SL and are published together with the SL (see [CH EPL](https://fhir.ch/ig/ch-epl/StructureDefinition-regulatedAuthorization-limitation.html), indicationCode). Since 1 August 2026 the ePL generates the indication code automatically for newly entered limitations. CH Core does not define or maintain this code list, updates follow the publication of the SL by the FOPH. 

* [EPR Confidentiality Code](StructureDefinition-ch-ext-epr-confidentialitycode.md) 
Extension for the confidentiality code according to the Swiss EPR regulation 

* [EPR Data Enterer](StructureDefinition-ch-ext-epr-dataenterer.md) 
Extension to define the information about the person and organization that entered data and the time of the data input. **Note:** This extension has its origin from CDA and is deprecated. It will be removed in a future version. 

* [EPR Information Recipient](StructureDefinition-ch-ext-epr-informationrecipient.md) 
Extension for a recipient of this document (corresponds to the addressee of a letter - person or organization). **DEPRECATED**: This extension has CDA origins and will be removed in a future version. 

* [EPR Time](StructureDefinition-ch-ext-epr-time.md) 
Additional timestamp for the author or other elements. **Note:** This extension has its origin from CDA and is deprecated. It will be removed in a future version. 

* [Responsible](StructureDefinition-ch-ext-responsible.md) 
Extension to reference the responsible for a professional service or product provided. 

