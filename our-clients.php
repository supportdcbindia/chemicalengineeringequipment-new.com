<?php
include "header.php";

$clients_arr = array(
    "oil_gas" => array(
        "tab_title" => "Oil & Gas",
        "logos_arr" => array(
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/oil-and-gas/iocl.webp",
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/oil-and-gas/hpcl.webp",
            ),
            "reliance" => array(
                "image_title" => "Reliance",
                "image_path" => "img/inner-page-client/oil-and-gas/reliance.webp",
            ),
            "nayara_energy" => array(
                "image_title" => "Nayara Energy",
                "image_path" => "img/inner-page-client/oil-and-gas/nayara-energy.webp",
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/oil-and-gas/bpcl.webp",
            ),
            "ongc" => array(
                "image_title" => "ONGC",
                "image_path" => "img/inner-page-client/oil-and-gas/ongc.webp",
            ),
            "gandi_oil" => array(
                "image_title" => "Gandi Oil Service",
                "image_path" => "img/inner-page-client/oil-and-gas/gandi-oil.jpg",
            ),
            "gps" => array(
                "image_title" => "Global Process System (GPS)",
                "image_path" => "img/inner-page-client/oil-and-gas/gps.jpg",
            ),
            "koc" => array(
                "image_title" => "Kuwait Oil Company",
                "image_path" => "img/inner-page-client/oil-and-gas/koc.jpg",
            ),
            "pt-south" => array(
                "image_title" => "Lenzing PT. South Pacific",
                "image_path" => "img/inner-page-client/oil-and-gas/pt-south.jpg",
            ),
            "ras-laffan" => array(
                "image_title" => "Ras Laffan Petro.",
                "image_path" => "img/inner-page-client/oil-and-gas/ras-laffan.jpg",
            ),
            "rumaila" => array(
                "image_title" => "Rumalia Oil Refinery",
                "image_path" => "img/inner-page-client/oil-and-gas/rumaila.jpg",
            ),
            "sabic" => array(
                "image_title" => "Saudi Basic Industries Co.",
                "image_path" => "img/inner-page-client/oil-and-gas/sabic.jpg",
            ),
            "saudi-aramco" => array(
                "image_title" => "Saudi Aramco",
                "image_path" => "img/inner-page-client/oil-and-gas/saudi-aramco.jpg",
            ),
            "shell" => array(
                "image_title" => "Shell Petroleum LLC",
                "image_path" => "img/inner-page-client/oil-and-gas/shell.jpg",
            ),
            "tawke-gas-injection" => array(
                "image_title" => "Tawke Gas Injection",
                "image_path" => "img/inner-page-client/oil-and-gas/tawke-gas-injection.jpg",
            ),
            "adnoc" => array(
                "image_title" => "Abu Dhabi National Oil Company",
                "image_path" => "img/inner-page-client/oil-and-gas/adnoc.jpg",
            ),
            "anton-petroleum" => array(
                "image_title" => "Anton Petroleum Technology",
                "image_path" => "img/inner-page-client/oil-and-gas/anton-petroleum.jpg",
            ),
            "bapco" => array(
                "image_title" => "Bahrain Petroleum Co.",
                "image_path" => "img/inner-page-client/oil-and-gas/bapco.jpg",
            ),
            "bogcl" => array(
                "image_title" => "Bashundhara Oil & Gas Co. Ltd.",
                "image_path" => "img/inner-page-client/oil-and-gas/bogcl.jpg",
            ),
            "cced" => array(
                "image_title" => "CC Energy Dev.",
                "image_path" => "img/inner-page-client/oil-and-gas/cced.jpg",
            ),
            "chemie-europe" => array(
                "image_title" => "Chemie Tech Malta Ltd.",
                "image_path" => "img/inner-page-client/oil-and-gas/chemie-europe.jpg",
            ),
            "daleel-petroleum" => array(
                "image_title" => "Daleel Petroleum LLC",
                "image_path" => "img/inner-page-client/oil-and-gas/daleel-petroleum.jpg",
            ),
            "dangote" => array(
                "image_title" => "Dangote Petroleum Refinery",
                "image_path" => "img/inner-page-client/oil-and-gas/dangote.jpg",
            ),
            "dno" => array(
                "image_title" => "DNO Oil And Gas",
                "image_path" => "img/inner-page-client/oil-and-gas/dno.jpg",
            ),
            "ebs" => array(
                "image_title" => "EBS Petroleum Co. Ltd.",
                "image_path" => "img/inner-page-client/oil-and-gas/ebs.jpg",
            ),
            "emirates" => array(
                "image_title" => "Emirates National Oil Company",
                "image_path" => "img/inner-page-client/oil-and-gas/emirates.jpg",
            ),
            "enmed-limited" => array(
                "image_title" => "Enmed Limited",
                "image_path" => "img/inner-page-client/oil-and-gas/enmed-limited.jpg",
            ),
        ),
    ),
    "water" => array(
        "tab_title" => "Water",
        "logos_arr" => array(
            "thermax" => array(
                "image_title" => "Thermax",
                "image_path" => "img/inner-page-client/water/thermax.webp",
            ),
            "ion_exchange" => array(
                "image_title" => "Ion Exchange",
                "image_path" => "img/inner-page-client/water/ion-exchange.webp",
            ),
            "lt" => array(
                "image_title" => "L&T",
                "image_path" => "img/inner-page-client/water/lt.webp",
            ),
            "wipro_water" => array(
                "image_title" => "Wipro Water",
                "image_path" => "img/inner-page-client/water/wipro-water.webp",
            ),
            "shapoorji" => array(
                "image_title" => "Shapoorji",
                "image_path" => "img/inner-page-client/water/shapoorji.webp",
            ),
            "adani_water" => array(
                "image_title" => "Adani Water",
                "image_path" => "img/inner-page-client/water/adani-water.webp",
            ),
            "nalco_water" => array(
                "image_title" => "NALCO Water",
                "image_path" => "img/inner-page-client/water/nalco-water.webp",
            ),
            "praj" => array(
                "image_title" => "Praj",
                "image_path" => "img/inner-page-client/water/prag.webp",
            ),
            "dubai_water_board" => array(
                "image_title" => "Dubai Water Board",
                "image_path" => "img/inner-page-client/water/dubai-water-board.webp",
            ),
            "srilanka_water_board" => array(
                "image_title" => "Srilanka Water Board",
                "image_path" => "img/inner-page-client/water/srilankan-water-board.webp",
            ),
            "mwts" => array(
                "image_title" => "Murugappa Water Tech.",
                "image_path" => "img/inner-page-client/water/mwts.jpg"
            ),
            "national-water-company" => array(
                "image_title" => "National Water Company",
                "image_path" => "img/inner-page-client/water/national-water-company.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy",
                "image_path" => "img/inner-page-client/water/nayara.jpg"
            ),
            "ovivo" => array(
                "image_title" => "Ovivo Water",
                "image_path" => "img/inner-page-client/water/ovivo.jpg"
            ),
            "pennar-industries" => array(
                "image_title" => "Pennar Industries",
                "image_path" => "img/inner-page-client/water/pennar-industries.jpg"
            ),
            "recycling-soltion" => array(
                "image_title" => "Recycling Soltion",
                "image_path" => "img/inner-page-client/water/recycling-soltion.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/water/reliance.jpg"
            ),
            "Suez-Water" => array(
                "image_title" => "Suez Water Tech.",
                "image_path" => "img/inner-page-client/water/Suez-Water.jpg"
            ),
            "wog" => array(
                "image_title" => "WOG Technologies",
                "image_path" => "img/inner-page-client/water/wog.jpg"
            ),
            "wte" => array(
                "image_title" => "WTE Infraprojects",
                "image_path" => "img/inner-page-client/water/wte.jpg"
            ),
            "xylem" => array(
                "image_title" => "Xylem Water",
                "image_path" => "img/inner-page-client/water/xylem.jpg"
            ),
            "aqua" => array(
                "image_title" => "Aqua Tech International",
                "image_path" => "img/inner-page-client/water/aqua.jpg"
            ),
            "aquatechnics" => array(
                "image_title" => "Aquatechnics Water",
                "image_path" => "img/inner-page-client/water/aquatechnics.jpg"
            ),
            "arvind" => array(
                "image_title" => "Arvind Envisol",
                "image_path" => "img/inner-page-client/water/arvind.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/water/bpcl.jpg"
            ),
            "ceco" => array(
                "image_title" => "CECO Environmental",
                "image_path" => "img/inner-page-client/water/ceco.jpg"
            ),
            "chembond" => array(
                "image_title" => "Chembond Clean Water",
                "image_path" => "img/inner-page-client/water/chembond.jpg"
            ),
            "Ecotopia-Water" => array(
                "image_title" => "Ecotopia Water Tech.",
                "image_path" => "img/inner-page-client/water/Ecotopia-Water.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/water/hpcl.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/water/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC",
                "image_path" => "img/inner-page-client/water/isgec.jpg"
            ),
            "jmc" => array(
                "image_title" => "JMC Projects",
                "image_path" => "img/inner-page-client/water/jmc.jpg"
            ),
            "lars" => array(
                "image_title" => "Lars Enviro",
                "image_path" => "img/inner-page-client/water/lars.jpg"
            ),
            "mm-enviro" => array(
                "image_title" => "MM Enviro Projects",
                "image_path" => "img/inner-page-client/water/mm-enviro.jpg"
            ),
        ),
    ),
    "goverment" => array(
        "tab_title" => "Goverment",
        "logos_arr" => array(
            "jjm" => array(
                "image_title" => "JJM",
                "image_path" => "img/inner-page-client/government/jjm.webp",
            ),
            "delhi_jal_board" => array(
                "image_title" => "Delhi Jal Board",
                "image_path" => "img/inner-page-client/government/delhi-jal-board.webp",
            ),
            "up_jal_nigam" => array(
                "image_title" => "UP Jal Nigam",
                "image_path" => "img/inner-page-client/government/up-jal-nigam.webp",
            ),
            "nmdc" => array(
                "image_title" => "NMDC",
                "image_path" => "img/inner-page-client/government/nmdc.webp",
            ),
            "gwssb" => array(
                "image_title" => "GWSSB",
                "image_path" => "img/inner-page-client/government/gwssb.webp",
            ),
            "bwssb" => array(
                "image_title" => "BWSSB",
                "image_path" => "img/inner-page-client/government/bwssb.webp",
            ),
            "kwssb" => array(
                "image_title" => "KWSSB",
                "image_path" => "img/inner-page-client/government/kwbbs.webp",
            ),
            "gnfc" => array(
                "image_title" => "GNFC",
                "image_path" => "img/inner-page-client/government/gnfc.webp",
            ),
            "isro" => array(
                "image_title" => "ISRO",
                "image_path" => "img/inner-page-client/government/isro.webp",
            ),
            "iit" => array(
                "image_title" => "IIT",
                "image_path" => "img/inner-page-client/government/iit.webp",
            ),
            "barc" => array(
                "image_title" => "BARC",
                "image_path" => "img/inner-page-client/government/barc.webp",
            ),
            "west_bengal_water" => array(
                "image_title" => "West Bengal Water",
                "image_path" => "img/inner-page-client/government/west-bengal-water.webp",
            ),
            "hmwssb" => array(
                "image_title" => "HMWSSB",
                "image_path" => "img/inner-page-client/government/hmwssb.webp",
            ),
            "odisa_water" => array(
                "image_title" => "Odisa Water",
                "image_path" => "img/inner-page-client/government/odisa-water.webp",
            ),
            "maharashtra_jivan_pradhikaran" => array(
                "image_title" => "Maharashtra Jivan Pradhikaran",
                "image_path" => "img/inner-page-client/government/maharashtra-jivan-pradhikaran.webp",
            ),
            "npcil" => array(
                "image_title" => "NPCIL",
                "image_path" => "img/inner-page-client/oil-and-gas/npcil.webp",
            ),
        ),
    ),
    "overseas" => array(
        "tab_title" => "Overseas",
        "logos_arr" => array(
            "saudi_aramco_saudi_arabia" => array(
                "image_title" => "Saudi Aramco, <br>Saudi Arabia",
                "image_path" => "img/inner-page-client/overseas/saudi-aramco.webp",
            ),
            "saipem_italy" => array(
                "image_title" => "Saipem, <br>Italy",
                "image_path" => "img/inner-page-client/overseas/saipem.webp",
            ),
            "perdaman_chemicals_fertilisers_australia" => array(
                "image_title" => "Perdaman Chemicals & Fertilisers, Australia",
                "image_path" => "img/inner-page-client/overseas/perdaman-chemicals.webp",
            ),
            "daleel_petroleum_oman" => array(
                "image_title" => "Daleel Petroleum, <br>Oman",
                "image_path" => "img/inner-page-client/overseas/daleel-petroleum.webp",
            ),
            "shell_petroleum_usa" => array(
                "image_title" => "Shell Petroleum,USA",
                "image_path" => "img/inner-page-client/overseas/shell.webp",
            ),
            "kuwait_oil_company_kuwait" => array(
                "image_title" => "Kuwait Oil Company(KOC), Kuwait",
                "image_path" => "img/inner-page-client/overseas/kuwait-oil-company.webp",
            ),
            "tawke_gas_injection_facility_iraq" => array(
                "image_title" => "Tawke Gas injection facility, Iraq",
                "image_path" => "img/inner-page-client/overseas/tawke-gas-injection.webp",
            ),
            "vedanta_zinc_international_south_africa" => array(
                "image_title" => "Vedanta Zinc International (BMM), South Africa",
                "image_path" => "img/inner-page-client/overseas/vedanta-zinc-international.webp",
            ),
            "oq_exploration_product_oman" => array(
                "image_title" => "OQ Exploration & Product, Oman",
                "image_path" => "img/inner-page-client/overseas/oq.webp",
            ),
            "qatar_fertiliser_company_qatar" => array(
                "image_title" => "Qatar Fertiliser Company, Qatar",
                "image_path" => "img/inner-page-client/overseas/qatar-fertiliser-company.webp",
            ),
            "basundhara_bdesh" => array(
                "image_title" => "Basundhara, B'desh",
                "image_path" => "img/inner-page-client/overseas/bashundhara-group.webp",
            ),
            "north_caspian_oil_company_kazakhstan" => array(
                "image_title" => "North Caspian Oil Company, Kazakhstan",
                "image_path" => "img/inner-page-client/overseas/north-caspian-oil-company.webp",
            ),
            "emirates_national_oil_company_uae" => array(
                "image_title" => "Emirates National Oil Company, UAE",
                "image_path" => "img/inner-page-client/overseas/emirates-national-oil-company.webp",
            ),
            "basundhara_oil_gas_bdesh" => array(
                "image_title" => "Basundhara Oil & Gas, B'desh",
                "image_path" => "img/inner-page-client/overseas/bashudhara.webp",
            ),
            "hyundai_engineering_construction_limited_south" => array(
                "image_title" => "Hyundai Engineering & Construction Limited, South ",
                "image_path" => "img/inner-page-client/overseas/hyundai-engineering.webp",
            ),
            "dubai_water_board" => array(
                "image_title" => "Dubai Water Board",
                "image_path" => "img/inner-page-client/overseas/dubai-water-board.webp",
            ),
            "srilankan_water_board" => array(
                "image_title" => "Srilankan Water Board",
                "image_path" => "img/inner-page-client/overseas/srilankan-water-board.webp",
            ),
        ),
    ),
    "mineral_mining" => array(
        "tab_title" => "Mineral & Mining",
        "logos_arr" => array(
            "vedanta_zinc_international_south_africa" => array(
                "image_title" => "Vedanta Zinc International (BMM), South Africa",
                "image_path" => "img/inner-page-client/mineral-and-mining/vedanta-zinc-international.webp",
            ),
            "tega_mcnally_minerals_limited" => array(
                "image_title" => "Tega McNally Minerals Limited ",
                "image_path" => "img/inner-page-client/mineral-and-mining/tega-macally-minerals.webp",
            ),
            "takraf_group" => array(
                "image_title" => "TAKRAF Group (DELKOR)",
                "image_path" => "img/inner-page-client/mineral-and-mining/takraf-group.webp",
            ),
            "kundan_group" => array(
                "image_title" => "Kundan Group",
                "image_path" => "img/inner-page-client/mineral-and-mining/kundan-group.webp",
            ),
        ),
    ),
    "chemical_fertilizer" => array(
        "tab_title" => "Chemical & Fertilizer",
        "logos_arr" => array(
            "tata_chemicals" => array(
                "image_title" => "Tata Chemicals",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/tata-chemicals.webp",
            ),
            "glenmark" => array(
                "image_title" => "Glenmark",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/glenmark.webp",
            ),
            "deepak_group" => array(
                "image_title" => "Deepak Group",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/deepak-group.webp",
            ),
            "srf" => array(
                "image_title" => "SRF",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/srf.webp",
            ),
            "jubilant" => array(
                "image_title" => "Jubilant",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/jubilant.webp",
            ),
            "chambal_fertilizer" => array(
                "image_title" => "Chambal Fertilizer",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/chambal-fertilizer.webp",
            ),
            "iffco" => array(
                "image_title" => "IFFCO",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/iffco.webp",
            ),
            "indo" => array(
                "image_title" => "Indo Amines Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/indo.jpg"
            ),
            "iocl" => array(
                "image_title" => "Indian Oil Corporation Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC Heavy Engineering Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/isgec.jpg"
            ),
            "jay-chemicals" => array(
                "image_title" => "Jay Chemical Industries Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/jay-chemicals.jpg"
            ),
            "kcl" => array(
                "image_title" => "Kanoria Chemicals & Ind Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/kcl.jpg"
            ),
            "kfl" => array(
                "image_title" => "Kribhco Fertilizers Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/kfl.jpg"
            ),
            "klj" => array(
                "image_title" => "KLJ Organics Qatar WLL",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/klj.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/nayara.jpg"
            ),
            "occl" => array(
                "image_title" => "Oriental Carbon & Chemicals Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/occl.jpg"
            ),
            "pidilite" => array(
                "image_title" => "Pidilite Industries Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/pidilite.jpg"
            ),
            "privi" => array(
                "image_title" => "PRIVI ORGANICS INDIA LTD",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/privi.jpg"
            ),
            "qafco" => array(
                "image_title" => "Qatar Fertiliser Company (QAFCO)",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/qafco.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/reliance.jpg"
            ),
            "thermax" => array(
                "image_title" => "Thermax Limited Chemical Division",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/thermax.jpg"
            ),
            "aditya-birla-chemicals" => array(
                "image_title" => "Aditya Birla Group - Chemical Division",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/aditya-birla-chemicals.jpg"
            ),
            "agrocel" => array(
                "image_title" => "Agrocel Industries Private Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/agrocel.jpg"
            ),
            "alkyl" => array(
                "image_title" => "Alkyl Amines Chemicals Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/alkyl.jpg"
            ),
            "atul" => array(
                "image_title" => "Atul Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/atul.jpg"
            ),
            "bpcl" => array(
                "image_title" => "Bharat Petroleum Corporation Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/bpcl.jpg"
            ),
            "continental-carbon" => array(
                "image_title" => "Continental Carbon Eco Technology",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/continental-carbon.jpg"
            ),
            "coromandal" => array(
                "image_title" => "Coromandel International Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/coromandal.jpg"
            ),
            "dcm" => array(
                "image_title" => "DCM Shriram Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/dcm.jpg"
            ),
            "deepak" => array(
                "image_title" => "Deepak Phenolics Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/deepak.jpg"
            ),
            "dorf" => array(
                "image_title" => "Dorf Ketal Chemicals",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/dorf.jpg"
            ),
            "fbl" => array(
                "image_title" => "Fermenta Biotech Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/fbl.jpg"
            ),
            "gsfcl" => array(
                "image_title" => "GSFCL",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/gsfcl.jpg"
            ),
            "gujarat-organic" => array(
                "image_title" => "Gujarat Organics Limited",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/gujarat-organic.jpg"
            ),
            "hpc" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/chemical-and-fertilizer/hpcl.jpg"
            ),
        ),
    ),
    "power_steel" => array(
        "tab_title" => "Power & Steel",
        "logos_arr" => array(
            "ntpc" => array(
                "image_title" => "NTPC",
                "image_path" => "img/inner-page-client/power/ntpc.webp"
            ),
            "bhel" => array(
                "image_title" => "BHEL",
                "image_path" => "img/inner-page-client/power/bhel.webp"
            ),
            "bgr_energy" => array(
                "image_title" => "BGR Energy",
                "image_path" => "img/inner-page-client/power/bgr-energy.webp"
            ),
            "adani_power" => array(
                "image_title" => "Adani Power",
                "image_path" => "img/inner-page-client/power/adani-power.webp"
            ),
            "lt_power" => array(
                "image_title" => "L&T Power",
                "image_path" => "img/inner-page-client/power/lt-power.webp"
            ),
            "jaypee_power" => array(
                "image_title" => "Jaypee Power",
                "image_path" => "img/inner-page-client/power/jaypee-power.webp"
            ),
            "first_solar" => array(
                "image_title" => "First Solar",
                "image_path" => "img/inner-page-client/power/first-solar.webp"
            ),
            "tata_solar" => array(
                "image_title" => "Tata Solar",
                "image_path" => "img/inner-page-client/power/tata-solar.webp"
            ),
            "hindalco" => array(
                "image_title" => "Hindalco",
                "image_path" => "img/inner-page-client/power/hindalco.webp"
            ),
            "tata_steel" => array(
                "image_title" => "Tata Steel",
                "image_path" => "img/inner-page-client/steel/tata-steel.webp"
            ),
            "jsw" => array(
                "image_title" => "JSW",
                "image_path" => "img/inner-page-client/steel/jsw-steel.webp"
            ),
            "sail" => array(
                "image_title" => "SAIL",
                "image_path" => "img/inner-page-client/steel/sail.webp"
            ),
            "hyundai_steel_india_ltd" => array(
                "image_title" => "Hyundai Steel India Ltd",
                "image_path" => "img/inner-page-client/steel/hyundai-steel.webp"
            ),
            "jindal_steel" => array(
                "image_title" => "Jindal Steel",
                "image_path" => "img/inner-page-client/steel/jindal.webp"
            ),
            "npcil" => array(
                "image_title" => "NPCIL",
                "image_path" => "img/inner-page-client/power-steel/npcil.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/power-steel/reliance.jpg"
            ),
            "rgppl" => array(
                "image_title" => "RGPPL",
                "image_path" => "img/inner-page-client/power-steel/rgppl.jpg"
            ),
            "rmg" => array(
                "image_title" => "RMG Alloy Steel",
                "image_path" => "img/inner-page-client/power-steel/rmg.jpg"
            ),
            "santol" => array(
                "image_title" => "Shantol Green",
                "image_path" => "img/inner-page-client/power-steel/santol.jpg"
            ),
            "shreeyam" => array(
                "image_title" => "Shreeyam Power And Steel Ind.",
                "image_path" => "img/inner-page-client/power-steel/shreeyam.jpg"
            ),
            "srhshl" => array(
                "image_title" => "Shree Rayalaseema",
                "image_path" => "img/inner-page-client/power-steel/srhshl.jpg"
            ),
            "tata-power" => array(
                "image_title" => "TATA Power Company",
                "image_path" => "img/inner-page-client/power-steel/tata-power.jpg"
            ),
            "tata-sponge" => array(
                "image_title" => "TATA Sponge Iron",
                "image_path" => "img/inner-page-client/power-steel/tata-sponge.jpg"
            ),
            "thermax" => array(
                "image_title" => "Thermax Energy Sol.",
                "image_path" => "img/inner-page-client/power-steel/thermax.jpg"
            ),
            "uriel" => array(
                "image_title" => "URIEL",
                "image_path" => "img/inner-page-client/power-steel/uriel.jpg"
            ),
            "arcelormittal" => array(
                "image_title" => "Arcelor Mittal",
                "image_path" => "img/inner-page-client/power-steel/arcelormittal.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/power-steel/bpcl.jpg"
            ),
            "cauvery-steels" => array(
                "image_title" => "Cauvery Iron & Steel",
                "image_path" => "img/inner-page-client/power-steel/cauvery-steels.jpg"
            ),
            "essar" => array(
                "image_title" => "Essar Mahan Power Plant",
                "image_path" => "img/inner-page-client/power-steel/essar.jpg"
            ),
            "gopani" => array(
                "image_title" => "Gopani Iron & Power",
                "image_path" => "img/inner-page-client/power-steel/gopani.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/power-steel/hpcl.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/power-steel/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC",
                "image_path" => "img/inner-page-client/power-steel/isgec.jpg"
            ),
            "mpl" => array(
                "image_title" => "Maithon Power Limited",
                "image_path" => "img/inner-page-client/power-steel/mpl.jpg"
            ),
            "msp" => array(
                "image_title" => "MSP Steel & Power",
                "image_path" => "img/inner-page-client/power-steel/msp.jpg"
            ),
            "mt" => array(
                "image_title" => "MT",
                "image_path" => "img/inner-page-client/power-steel/mt.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy",
                "image_path" => "img/inner-page-client/power-steel/nayara.jpg"
            ),
            "nlc" => array(
                "image_title" => "NLC",
                "image_path" => "img/inner-page-client/power-steel/nlc.jpg"
            ),
        ),
    ),
    "distillery" => array(
        "tab_title" => "Distillery",
        "logos_arr" => array(
            "praj" => array(
                "image_title" => "Praj",
                "image_path" => "img/inner-page-client/distillery/praj.webp",
            ),
            "radico_khaitan" => array(
                "image_title" => "Radico Khaitan",
                "image_path" => "img/inner-page-client/distillery/radico-khaitan.webp",
            ),
            "carlsberg" => array(
                "image_title" => "Carlsberg",
                "image_path" => "img/inner-page-client/distillery/carlsberg.webp",
            ),
            "united_breweries" => array(
                "image_title" => "United Breweries",
                "image_path" => "img/inner-page-client/distillery/united-breweries.webp",
            ),
            "coca_cola" => array(
                "image_title" => "Coca cola",
                "image_path" => "img/inner-page-client/distillery/coca-cola.webp",
            ),
            "dhampur" => array(
                "image_title" => "Dhampur Sugar Mills",
                "image_path" => "img/inner-page-client/distillery/dhampur.jpg"
            ),
            "globus-spirits" => array(
                "image_title" => "Globus Spirits",
                "image_path" => "img/inner-page-client/distillery/globus-spirits.jpg"
            ),
            "gobind-sugar" => array(
                "image_title" => "Gobind Sugar Mills",
                "image_path" => "img/inner-page-client/distillery/gobind-sugar.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/distillery/hpcl.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/distillery/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC",
                "image_path" => "img/inner-page-client/distillery/isgec.jpg"
            ),
            "kadwa" => array(
                "image_title" => "M/s Kadwa Sahakari",
                "image_path" => "img/inner-page-client/distillery/kadwa.jpg"
            ),
            "kpr" => array(
                "image_title" => "K.P.R Sugar Mill",
                "image_path" => "img/inner-page-client/distillery/kpr.jpg"
            ),
            "lokmangal" => array(
                "image_title" => "Lokmangal Sugar",
                "image_path" => "img/inner-page-client/distillery/lokmangal.jpg"
            ),
            "magadh" => array(
                "image_title" => "Magadh Sugar",
                "image_path" => "img/inner-page-client/distillery/magadh.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy",
                "image_path" => "img/inner-page-client/distillery/nayara.jpg"
            ),
            "nellikuppam-sugar-factory" => array(
                "image_title" => "Nellikuppam",
                "image_path" => "img/inner-page-client/distillery/nellikuppam-sugar-factory.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/distillery/reliance.jpg"
            ),
            "sadguru-sri-sri" => array(
                "image_title" => "Sadguru Sri Sri",
                "image_path" => "img/inner-page-client/distillery/sadguru-sri-sri.jpg"
            ),
            "satish-sugars" => array(
                "image_title" => "Satish Sugars",
                "image_path" => "img/inner-page-client/distillery/satish-sugars.jpg"
            ),
            "shree-renuka" => array(
                "image_title" => "Shree Renuka Sugars",
                "image_path" => "img/inner-page-client/distillery/shree-renuka.jpg"
            ),
            "shri-dutt" => array(
                "image_title" => "Shri Dutt India Private",
                "image_path" => "img/inner-page-client/distillery/shri-dutt.jpg"
            ),
            "shri-prabhulingeshwar" => array(
                "image_title" => "Shri Prabhulingeshwar",
                "image_path" => "img/inner-page-client/distillery/shri-prabhulingeshwar.jpg"
            ),
            "simbhaoli" => array(
                "image_title" => "Simbhaoli Sugars",
                "image_path" => "img/inner-page-client/distillery/simbhaoli.jpg"
            ),
            "universal-forces" => array(
                "image_title" => "Universal Forces Ind.",
                "image_path" => "img/inner-page-client/distillery/universal-forces.jpg"
            ),
            "ad" => array(
                "image_title" => "Ashoka Distillers",
                "image_path" => "img/inner-page-client/distillery/ad.jpg"
            ),
            "athani-sugars" => array(
                "image_title" => "Athani Sugars",
                "image_path" => "img/inner-page-client/distillery/athani-sugars.jpg"
            ),
            "bajaj-sugar" => array(
                "image_title" => "Bajaj Hindusthan Sugar",
                "image_path" => "img/inner-page-client/distillery/bajaj-sugar.jpg"
            ),
            "balaji-sugar" => array(
                "image_title" => "Shri Balaji Sugars",
                "image_path" => "img/inner-page-client/distillery/balaji-sugar.jpg"
            ),
            "balrampur" => array(
                "image_title" => "Balrampur Chini Mills",
                "image_path" => "img/inner-page-client/distillery/balrampur.jpg"
            ),
            "batala" => array(
                "image_title" => "Batala Co. Sugar",
                "image_path" => "img/inner-page-client/distillery/batala.jpg"
            ),
            "bcsskl" => array(
                "image_title" => "BCSSKL",
                "image_path" => "img/inner-page-client/distillery/bcsskl.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/distillery/bpcl.jpg"
            ),
            "chambal" => array(
                "image_title" => "Chambal Breweries & Dis.",
                "image_path" => "img/inner-page-client/distillery/chambal.jpg"
            ),
            "core-green" => array(
                "image_title" => "Core Green Sugar & Fuels",
                "image_path" => "img/inner-page-client/distillery/core-green.jpg"
            ),
            "dalmia" => array(
                "image_title" => "Dalmia Bharat Sugar",
                "image_path" => "img/inner-page-client/distillery/dalmia.jpg"
            ),
        ),
    ),
    "textile" => array(
        "tab_title" => "Textile",
        "logos_arr" => array(
            "arvind" => array(
                "image_title" => "Arvind",
                "image_path" => "img/inner-page-client/textile/arvind.webp"
            ),
            "welspun" => array(
                "image_title" => "Welspun",
                "image_path" => "img/inner-page-client/textile/welspun.webp"
            ),
            "chiripal" => array(
                "image_title" => "Chiripal",
                "image_path" => "img/inner-page-client/textile/chiripal.webp"
            ),
            "reliance_polyster" => array(
                "image_title" => "Reliance Polyster",
                "image_path" => "img/inner-page-client/textile/reliance-olyster.webp"
            ),
            "bhilosa" => array(
                "image_title" => "Bhilosa",
                "image_path" => "img/inner-page-client/textile/bhilosa.webp"
            ),
            "grasim" => array(
                "image_title" => "Grasim",
                "image_path" => "img/inner-page-client/textile/grasim.webp"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy",
                "image_path" => "img/inner-page-client/textile/nayara.jpg"
            ),
            "parth-textiles" => array(
                "image_title" => "Parth Textiles",
                "image_path" => "img/inner-page-client/textile/parth-textiles.jpg"
            ),
            "pee-vee" => array(
                "image_title" => "Pee Vee Textile",
                "image_path" => "img/inner-page-client/textile/pee-vee.jpg"
            ),
            "ranisati" => array(
                "image_title" => "Ranisati Fabric Mills",
                "image_path" => "img/inner-page-client/textile/ranisati.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/textile/reliance.jpg"
            ),
            "sanathan" => array(
                "image_title" => "Sanathan Textiles",
                "image_path" => "img/inner-page-client/textile/sanathan.jpg"
            ),
            "trident" => array(
                "image_title" => "Trident InfoTech",
                "image_path" => "img/inner-page-client/textile/trident.jpg"
            ),
            "arvind-envisol" => array(
                "image_title" => "Arvind Envisol",
                "image_path" => "img/inner-page-client/textile/arvind-envisol.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/textile/bpcl.jpg"
            ),
            "dodhia" => array(
                "image_title" => "Dodhia Synthetics",
                "image_path" => "img/inner-page-client/textile/dodhia.jpg"
            ),
            "globe-textiles" => array(
                "image_title" => "Globe Denwash",
                "image_path" => "img/inner-page-client/textile/globe-textiles.jpg"
            ),
            "hayleys" => array(
                "image_title" => "Hayleys Fabric PLC",
                "image_path" => "img/inner-page-client/textile/hayleys.jpg"
            ),
            "hemlines" => array(
                "image_title" => "Hemlines Textile Exports",
                "image_path" => "img/inner-page-client/textile/hemlines.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/textile/hpcl.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/textile/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC",
                "image_path" => "img/inner-page-client/textile/isgec.jpg"
            ),
            "kcm" => array(
                "image_title" => "Kumar Cotton Mills",
                "image_path" => "img/inner-page-client/textile/kcm.jpg"
            ),
            "lumiere" => array(
                "image_title" => "Lumiere Textiles",
                "image_path" => "img/inner-page-client/textile/lumiere.jpg"
            ),
            "luthra" => array(
                "image_title" => "Luthra Group",
                "image_path" => "img/inner-page-client/textile/luthra.jpg"
            ),
            "nahar-group" => array(
                "image_title" => "Nahar Group of Companies",
                "image_path" => "img/inner-page-client/textile/nahar-group.jpg"
            ),

        ),
    ),
    "automobile" => array(
        "tab_title" => "Automobile",
        "logos_arr" => array(
            "honda" => array(
                "image_title" => "Honda",
                "image_path" => "img/inner-page-client/automobile/honda.webp"
            ),
            "hyundai" => array(
                "image_title" => "Hyundai",
                "image_path" => "img/inner-page-client/automobile/hyundai.webp"
            ),
            "mahindra" => array(
                "image_title" => "Mahindra",
                "image_path" => "img/inner-page-client/automobile/mahindra.webp"
            ),
            "tvs" => array(
                "image_title" => "TVS",
                "image_path" => "img/inner-page-client/automobile/tvs.webp"
            ),
            "maruti_suzuki" => array(
                "image_title" => "Maruti Suzuki",
                "image_path" => "img/inner-page-client/automobile/maruti-suzuki.webp"
            ),
            "piaggio" => array(
                "image_title" => "Piaggio Vehicles",
                "image_path" => "img/inner-page-client/automobile/piaggio.jpg"
            ),
        ),
    ),
    "dairy_food_agro" => array(
        "tab_title" => "Dairy, Food, Agro",
        "logos_arr" => array(
            "amul" => array(
                "image_title" => "Amul",
                "image_path" => "img/inner-page-client/dairy-food-agro/amul.webp",
            ),
            "sumul" => array(
                "image_title" => "Sumul",
                "image_path" => "img/inner-page-client/dairy-food-agro/sumul.webp",
            ),
            "patanjali" => array(
                "image_title" => "Patanjali",
                "image_path" => "img/inner-page-client/dairy-food-agro/patanjali.webp",
            ),
            "hul" => array(
                "image_title" => "HUL",
                "image_path" => "img/inner-page-client/dairy-food-agro/hul.webp",
            ),
            "alfa_laval" => array(
                "image_title" => "Alfa Laval",
                "image_path" => "img/inner-page-client/dairy-food-agro/alfa-laval.webp",
            ),
            "bunge" => array(
                "image_title" => "Bunge",
                "image_path" => "img/inner-page-client/dairy-food-agro/bunge.webp",
            ),
            "dhanuka_agritech" => array(
                "image_title" => "Dhanuka Agritech",
                "image_path" => "img/inner-page-client/dairy-food-agro/dhanuka.webp",
            ),
            "krishaj" => array(
                "image_title" => "Krishi Rasayan",
                "image_path" => "img/inner-page-client/dairy-food-agro/krishaj.jpg"
            ),
            "naik" => array(
                "image_title" => "Naik Frozen Foods",
                "image_path" => "img/inner-page-client/dairy-food-agro/naik.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/nayara.jpg"
            ),
            "nddb" => array(
                "image_title" => "National Dairy",
                "image_path" => "img/inner-page-client/dairy-food-agro/nddb.jpg"
            ),
            "paras" => array(
                "image_title" => "Paras Dairy",
                "image_path" => "img/inner-page-client/dairy-food-agro/paras.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance",
                "image_path" => "img/inner-page-client/dairy-food-agro/reliance.jpg"
            ),
            "sheel-chand-agroils" => array(
                "image_title" => "Sheel Oil And Fats",
                "image_path" => "img/inner-page-client/dairy-food-agro/sheel-chand-agroils.jpg"
            ),
            "vafpcl" => array(
                "image_title" => "VAFPCL",
                "image_path" => "img/inner-page-client/dairy-food-agro/vafpcl.jpg"
            ),
            "vidya" => array(
                "image_title" => "Vidya Dairy",
                "image_path" => "img/inner-page-client/dairy-food-agro/vidya.jpg"
            ),
            "vkl" => array(
                "image_title" => "VKL Seasoning",
                "image_path" => "img/inner-page-client/dairy-food-agro/vkl.jpg"
            ),
            "wacot" => array(
                "image_title" => "Wacot Rice",
                "image_path" => "img/inner-page-client/dairy-food-agro/wacot.jpg"
            ),
            "banas" => array(
                "image_title" => "Banas Dairy",
                "image_path" => "img/inner-page-client/dairy-food-agro/banas.jpg"
            ),
            "bn-group" => array(
                "image_title" => "BN Agritech Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/bn-group.jpg"
            ),
            "bpcl" => array(
                "image_title" => "Bharat Petroleum",
                "image_path" => "img/inner-page-client/dairy-food-agro/bpcl.jpg"
            ),
            "dakshina-kannada" => array(
                "image_title" => "Dakshina Kannada Co.",
                "image_path" => "img/inner-page-client/dairy-food-agro/dakshina-kannada.jpg"
            ),
            "dinshaws" => array(
                "image_title" => "Dinshaws Dairy Foods Private Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/dinshaws.jpg"
            ),
            "fbl" => array(
                "image_title" => "Fermenta Bio Tech Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/fbl.jpg"
            ),
            "ganpati-dairy" => array(
                "image_title" => "Ganpati Dairy Products Private Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/ganpati-dairy.jpg"
            ),
            "gokul" => array(
                "image_title" => "Gokul Agro Resources Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/gokul.jpg"
            ),
            "hpcl" => array(
                "image_title" => "Hindustan Petroleum Corporation Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/hpcl.jpg"
            ),
            "idef" => array(
                "image_title" => "Indian Dairy Equipment & Fabricators",
                "image_path" => "img/inner-page-client/dairy-food-agro/idef.jpg"
            ),
            "iocl" => array(
                "image_title" => "Indian Oil Corporation Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/iocl.jpg"
            ),
            "iscon-balaji" => array(
                "image_title" => "Iscon Balaji Foods Private Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/iscon-balaji.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC Heavy Engineering Limited",
                "image_path" => "img/inner-page-client/dairy-food-agro/isgec.jpg"
            ),
            "jan-shikshan-sansthan" => array(
                "image_title" => "Jan Shiksha Evam Vikash Sangathan",
                "image_path" => "img/inner-page-client/dairy-food-agro/jan-shikshan-sansthan.jpg"
            ),
        ),
    ),
    "paper" => array(
        "tab_title" => "Paper",
        "logos_arr" => array(
            "jk_paper" => array(
                "image_title" => "JK paper",
                "image_path" => "img/inner-page-client/paper/jk-paper.webp"
            ),
            "itc" => array(
                "image_title" => "ITC",
                "image_path" => "img/inner-page-client/paper/itc.webp"
            ),
            "nr_agarwal" => array(
                "image_title" => "NR Agarwal",
                "image_path" => "img/inner-page-client/paper/nr-agarwal.webp"
            ),
            "nepal_pump" => array(
                "image_title" => "Nepal Pump",
                "image_path" => "img/inner-page-client/paper/nepal-pump.webp"
            ),
            "banknote_paper_mill" => array(
                "image_title" => "Banknote Paper Mill",
                "image_path" => "img/inner-page-client/paper/banknote.webp"
            ),
            "kuantum-pappers" => array(
                "image_title" => "Kuantum Paper Mill",
                "image_path" => "img/inner-page-client/paper/kuantum-pappers.jpg"
            ),
            "lemit" => array(
                "image_title" => "Lemit Papers LLP",
                "image_path" => "img/inner-page-client/paper/lemit.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy Limited",
                "image_path" => "img/inner-page-client/paper/nayara.jpg"
            ),
            "param" => array(
                "image_title" => "Param Kraft Paper",
                "image_path" => "img/inner-page-client/paper/param.jpg"
            ),
            "premier-tissues" => array(
                "image_title" => "Premier Tissues",
                "image_path" => "img/inner-page-client/paper/premier-tissues.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/paper/reliance.jpg"
            ),
            "ruchira" => array(
                "image_title" => "Ruchira Papers",
                "image_path" => "img/inner-page-client/paper/ruchira.jpg"
            ),
            "sabarmati-papers" => array(
                "image_title" => "Sabarmati Papers",
                "image_path" => "img/inner-page-client/paper/sabarmati-papers.jpg"
            ),
            "sainsons" => array(
                "image_title" => "Sainsons Paper Industries",
                "image_path" => "img/inner-page-client/paper/sainsons.jpg"
            ),
            "shah-paper-mills" => array(
                "image_title" => "Shah Paper Mills",
                "image_path" => "img/inner-page-client/paper/shah-paper-mills.jpg"
            ),
            "sipm" => array(
                "image_title" => "The South India Paper Mills",
                "image_path" => "img/inner-page-client/paper/sipm.jpg"
            ),
            "sri-andal" => array(
                "image_title" => "Sri Andal Paper Mills",
                "image_path" => "img/inner-page-client/paper/sri-andal.jpg"
            ),
            "stark-ridge-paper" => array(
                "image_title" => "Stark Ridge Paper",
                "image_path" => "img/inner-page-client/paper/stark-ridge-paper.jpg"
            ),
            "sunshine-pap-tech" => array(
                "image_title" => "Sunshine Pap-Tech",
                "image_path" => "img/inner-page-client/paper/sunshine-pap-tech.jpg"
            ),
            "tnpl" => array(
                "image_title" => "Tamilnadu Newsprint & Papers Limited",
                "image_path" => "img/inner-page-client/paper/tnpl.jpg"
            ),
            "venketeshwara-paper" => array(
                "image_title" => "Venketeshwara Paper",
                "image_path" => "img/inner-page-client/paper/venketeshwara-paper.jpg"
            ),
            "wcpml" => array(
                "image_title" => "West Coast Paper Mill",
                "image_path" => "img/inner-page-client/paper/wcpml.jpg"
            ),
            "welspun" => array(
                "image_title" => "Welspun Enterprises",
                "image_path" => "img/inner-page-client/paper/welspun.jpg"
            ),
            "yash-pakka" => array(
                "image_title" => "Yash Pakka Limited",
                "image_path" => "img/inner-page-client/paper/yash-pakka.jpg"
            ),
            "amrit-paper" => array(
                "image_title" => "Amrit Papers",
                "image_path" => "img/inner-page-client/paper/amrit-paper.jpg"
            ),
            "aryan-paper" => array(
                "image_title" => "Aryan Paper Mills",
                "image_path" => "img/inner-page-client/paper/aryan-paper.jpg"
            ),
            "ashapura-minechem" => array(
                "image_title" => "Ashapura Perfoclay",
                "image_path" => "img/inner-page-client/paper/ashapura-minechem.jpg"
            ),
            "bindals-paper" => array(
                "image_title" => "Bindal Paper Mills",
                "image_path" => "img/inner-page-client/paper/bindals-paper.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/paper/bpcl.jpg"
            ),
            "deevya" => array(
                "image_title" => "Deevya Shakti Paper Mills",
                "image_path" => "img/inner-page-client/paper/deevya.jpg"
            ),
            "everest-pulp-paper" => array(
                "image_title" => "Everest Pulp And Paper",
                "image_path" => "img/inner-page-client/paper/everest-pulp-paper.jpg"
            ),
            "gayatrishakti" => array(
                "image_title" => "Gayatrishakti Paper & Boards",
                "image_path" => "img/inner-page-client/paper/gayatrishakti.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/paper/hpcl.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/paper/iocl.jpg"
            ),
            "krishna-papers" => array(
                "image_title" => "Krishna Paper Products",
                "image_path" => "img/inner-page-client/paper/krishna-papers.jpg"
            ),
        ),
    ),
    "cement" => array(
        "tab_title" => "Cement",
        "logos_arr" => array(
            "tapee_cement" => array(
                "image_title" => "Tapee Cement",
                "image_path" => "img/inner-page-client/cement/tapee-cement.jpg"
            ),
            "tokyo_cement" => array(
                "image_title" => "Tokyo Cement",
                "image_path" => "img/inner-page-client/cement/tokyo-cement.jpg"
            ),
            "wonder" => array(
                "image_title" => "Wonder Cement",
                "image_path" => "img/inner-page-client/cement/wonder.jpg"
            ),
            "zuari_cement" => array(
                "image_title" => "Zuari Cement",
                "image_path" => "img/inner-page-client/cement/zuari-cement.jpg"
            ),
            "ambuja" => array(
                "image_title" => "Ambuja Cement",
                "image_path" => "img/inner-page-client/cement/ambuja.jpg"
            ),
            "balaram_cements" => array(
                "image_title" => "Balaram Cement",
                "image_path" => "img/inner-page-client/cement/balaram-cements.jpg"
            ),
            "birla" => array(
                "image_title" => "Birla Corporation",
                "image_path" => "img/inner-page-client/cement/birla.jpg"
            ),
            "birla_white" => array(
                "image_title" => "Birla White Cement",
                "image_path" => "img/inner-page-client/cement/birla-white.jpg"
            ),
            "jk" => array(
                "image_title" => "JK Laxmi Cement",
                "image_path" => "img/inner-page-client/cement/jk.jpg"
            ),
            "sanghi" => array(
                "image_title" => "Sanghi Industries",
                "image_path" => "img/inner-page-client/cement/sanghi.jpg"
            ),
            "sidhee_cement" => array(
                "image_title" => "Gujarat Sidhee Cement",
                "image_path" => "img/inner-page-client/cement/sidhee-cement.jpg"
            ),
        ),
    ),
    "export_list" => array(
        "tab_title" => "Export List",
        "logos_arr" => array(
            "saudi-aramco" => array(
                "image_title" => "Saudi Aramco",
                "image_path" => "img/inner-page-client/export-list/saudi-aramco.jpg"
            ),
            "klj" => array(
                "image_title" => "KLJ Organics Qatar WLL",
                "image_path" => "img/inner-page-client/export-list/klj.jpg"
            ),
            "koc" => array(
                "image_title" => "Kuwait Oil Company",
                "image_path" => "img/inner-page-client/export-list/koc.jpg"
            ),
            "middle-east" => array(
                "image_title" => "Middle East Group of Co.",
                "image_path" => "img/inner-page-client/export-list/middle-east.jpg"
            ),
            "nayara" => array(
                "image_title" => "Nayara Energy Limited",
                "image_path" => "img/inner-page-client/export-list/nayara.jpg"
            ),
            "north-caspian" => array(
                "image_title" => "North Caspian Company",
                "image_path" => "img/inner-page-client/export-list/north-caspian.jpg"
            ),
            "ras-laffan" => array(
                "image_title" => "Ras Laffan Petro.",
                "image_path" => "img/inner-page-client/export-list/ras-laffan.jpg"
            ),
            "reliance" => array(
                "image_title" => "Reliance Industries",
                "image_path" => "img/inner-page-client/export-list/reliance.jpg"
            ),
            "rumaila" => array(
                "image_title" => "Rumalia Oil Refinery",
                "image_path" => "img/inner-page-client/export-list/rumaila.jpg"
            ),
            "saipem-clough" => array(
                "image_title" => "Saipem Clough",
                "image_path" => "img/inner-page-client/export-list/saipem-clough.jpg"
            ),
            "shell" => array(
                "image_title" => "Shell Petroleum",
                "image_path" => "img/inner-page-client/export-list/shell.jpg"
            ),
            "tasco" => array(
                "image_title" => "TASCO Industries Ltd",
                "image_path" => "img/inner-page-client/export-list/tasco.jpg"
            ),
            "tawke-gas-injection" => array(
                "image_title" => "Tawke Gas Injection facility AGI EPC",
                "image_path" => "img/inner-page-client/export-list/tawke-gas-injection.jpg"
            ),
            "thermax" => array(
                "image_title" => "Thermax International Limited",
                "image_path" => "img/inner-page-client/export-list/thermax.jpg"
            ),
            "vedanta" => array(
                "image_title" => "Vedanta Zinc International",
                "image_path" => "img/inner-page-client/export-list/vedanta.jpg"
            ),
            "anton-petroleum" => array(
                "image_title" => "Anton Petroleum Technology Group",
                "image_path" => "img/inner-page-client/export-list/anton-petroleum.jpg"
            ),
            "bapco" => array(
                "image_title" => "Bahrain Petroleum",
                "image_path" => "img/inner-page-client/export-list/bapco.jpg"
            ),
            "basco-paints" => array(
                "image_title" => "Basco Products K Ltd",
                "image_path" => "img/inner-page-client/export-list/basco-paints.jpg"
            ),
            "bogcl" => array(
                "image_title" => "Bashundhara Oil and Gas",
                "image_path" => "img/inner-page-client/export-list/bogcl.jpg"
            ),
            "cced" => array(
                "image_title" => "CC Enery Dev. LLC",
                "image_path" => "img/inner-page-client/export-list/cced.jpg"
            ),
            "chemie-europe" => array(
                "image_title" => "Chemie - Tech Malta",
                "image_path" => "img/inner-page-client/export-list/chemie-europe.jpg"
            ),
            "chemie-sharjah" => array(
                "image_title" => "Chemie Tech DMCC",
                "image_path" => "img/inner-page-client/export-list/chemie-sharjah.jpg"
            ),
            "daleel-petroleum" => array(
                "image_title" => "Daleel Petroleum LLC",
                "image_path" => "img/inner-page-client/export-list/daleel-petroleum.jpg"
            ),
            "dangote" => array(
                "image_title" => "Dangote Petroleum Refinery",
                "image_path" => "img/inner-page-client/export-list/dangote.jpg"
            ),
            "dno" => array(
                "image_title" => "DNO Oil And Gas",
                "image_path" => "img/inner-page-client/export-list/dno.jpg"
            ),
            "ebs" => array(
                "image_title" => "EBS Petroleum Company Ltd",
                "image_path" => "img/inner-page-client/export-list/ebs.jpg"
            ),
            "emirates" => array(
                "image_title" => "Emirates National Oil Company",
                "image_path" => "img/inner-page-client/export-list/emirates.jpg"
            ),
            "gandi-oil" => array(
                "image_title" => "Gandi Oil service Limited",
                "image_path" => "img/inner-page-client/export-list/gandi-oil.jpg"
            ),
            "gps" => array(
                "image_title" => "Global Process System",
                "image_path" => "img/inner-page-client/export-list/gps.jpg"
            ),
        ),
    ),
    "pharma_misc_customers" => array(
        "tab_title" => "Pharma & Misc. Customers",
        "logos_arr" => array(
            "amneal" => array(
                "image_title" => "Amneal Pharmaceuticals",
                "image_path" => "img/inner-page-client/pharma-misc-customers/amneal.jpg"
            ),
            "arch" => array(
                "image_title" => "Arch Pharmalabs",
                "image_path" => "img/inner-page-client/pharma-misc-customers/arch.jpg"
            ),
            "asha" => array(
                "image_title" => "Asha Cellulose",
                "image_path" => "img/inner-page-client/pharma-misc-customers/asha.jpg"
            ),
            "aurobindo" => array(
                "image_title" => "Aurobindo Pharmaceuticals",
                "image_path" => "img/inner-page-client/pharma-misc-customers/aurobindo.jpg"
            ),
            "covalent" => array(
                "image_title" => "Covalent Laboratories",
                "image_path" => "img/inner-page-client/pharma-misc-customers/covalent.jpg"
            ),
            "dr-lalpathlab" => array(
                "image_title" => "Dr. Lal PathLabs",
                "image_path" => "img/inner-page-client/pharma-misc-customers/dr-lalpathlab.jpg"
            ),
            "farmson" => array(
                "image_title" => "Farmson Pharma",
                "image_path" => "img/inner-page-client/pharma-misc-customers/farmson.jpg"
            ),
            "fbl" => array(
                "image_title" => "Fermenta Biotech Ltd.",
                "image_path" => "img/inner-page-client/pharma-misc-customers/fbl.jpg"
            ),
            "glenmark" => array(
                "image_title" => "Glenmark Pharma",
                "image_path" => "img/inner-page-client/pharma-misc-customers/glenmark.jpg"
            ),
            "ind-swift" => array(
                "image_title" => "Ind-Swift Laboratories",
                "image_path" => "img/inner-page-client/pharma-misc-customers/ind-swift.jpg"
            ),
            "life-first" => array(
                "image_title" => "Life First Pharma",
                "image_path" => "img/inner-page-client/pharma-misc-customers/life-first.jpg"
            ),
            "lyius" => array(
                "image_title" => "Lifius Pharma",
                "image_path" => "img/inner-page-client/pharma-misc-customers/lyius.jpg"
            ),
            "puniska" => array(
                "image_title" => "Puniska Healthcare",
                "image_path" => "img/inner-page-client/pharma-misc-customers/puniska.jpg"
            ),
            "srg" => array(
                "image_title" => "Shree Ganesh Remedies",
                "image_path" => "img/inner-page-client/pharma-misc-customers/srg.jpg"
            ),
            "synaptics" => array(
                "image_title" => "Synaptics Labs",
                "image_path" => "img/inner-page-client/pharma-misc-customers/synaptics.jpg"
            ),
            "torrent" => array(
                "image_title" => "Torrent Pharmaceuticals",
                "image_path" => "img/inner-page-client/pharma-misc-customers/torrent.jpg"
            ),
            "barc" => array(
                "image_title" => "BARC",
                "image_path" => "img/inner-page-client/pharma-misc-customers/barc.jpg"
            ),
            "bpcl" => array(
                "image_title" => "BPCL",
                "image_path" => "img/inner-page-client/pharma-misc-customers/bpcl.jpg"
            ),
            "buidco" => array(
                "image_title" => "Bihar Urban Infra.",
                "image_path" => "img/inner-page-client/pharma-misc-customers/buidco.jpg"
            ),
            "bwssb" => array(
                "image_title" => "BWSSB",
                "image_path" => "img/inner-page-client/pharma-misc-customers/bwssb.jpg"
            ),
            "chennai-metropolitan" => array(
                "image_title" => "CMWSSB",
                "image_path" => "img/inner-page-client/pharma-misc-customers/chennai-metropolitan.jpg"
            ),
            "delhi-jal-board" => array(
                "image_title" => "DELHI JAL BOARD",
                "image_path" => "img/inner-page-client/pharma-misc-customers/delhi-jal-board.jpg"
            ),
            "gwssb" => array(
                "image_title" => "GWSSB",
                "image_path" => "img/inner-page-client/pharma-misc-customers/gwssb.jpg"
            ),
            "gwssb-bhavnagar" => array(
                "image_title" => "GWSSB - Bhavnagar",
                "image_path" => "img/inner-page-client/pharma-misc-customers/gwssb-bhavnagar.jpg"
            ),
            "hazaribagh-jarkhand-water-supply" => array(
                "image_title" => "Hazaribagh Urban Water",
                "image_path" => "img/inner-page-client/pharma-misc-customers/hazaribagh-jarkhand-water-supply.jpg"
            ),
            "hmwssb" => array(
                "image_title" => "HMWSSB",
                "image_path" => "img/inner-page-client/pharma-misc-customers/hmwssb.jpg"
            ),
            "hpcl" => array(
                "image_title" => "HPCL",
                "image_path" => "img/inner-page-client/pharma-misc-customers/hpcl.jpg"
            ),
            "iit" => array(
                "image_title" => "Indian Ins. of Tech.",
                "image_path" => "img/inner-page-client/pharma-misc-customers/iit.jpg"
            ),
            "iocl" => array(
                "image_title" => "IOCL",
                "image_path" => "img/inner-page-client/pharma-misc-customers/iocl.jpg"
            ),
            "isgec" => array(
                "image_title" => "ISGEC Heavy Engineering",
                "image_path" => "img/inner-page-client/pharma-misc-customers/isgec.jpg"
            ),
            "isro" => array(
                "image_title" => "ISRO",
                "image_path" => "img/inner-page-client/pharma-misc-customers/isro.jpg"
            ),
            "jmada" => array(
                "image_title" => "JMADA",
                "image_path" => "img/inner-page-client/pharma-misc-customers/jmada.jpg"
            ),
            "juidco" => array(
                "image_title" => "JUIDCO",
                "image_path" => "img/inner-page-client/pharma-misc-customers/juidco.jpg"
            ),
            "karnataka-urban-water" => array(
                "image_title" => "Karnataka Urban Water",
                "image_path" => "img/inner-page-client/pharma-misc-customers/karnataka-urban-water.jpg"
            ),
            "national-water-company" => array(
                "image_title" => "National Water Company",
                "image_path" => "img/inner-page-client/pharma-misc-customers/national-water-company.jpg"
            ),
            "navi-mumbai" => array(
                "image_title" => "Navi Mumbai Mun. Co.",
                "image_path" => "img/inner-page-client/pharma-misc-customers/navi-mumbai.jpg"
            ),
            "nigdi-pcmc" => array(
                "image_title" => "Chindwad Municipal Co",
                "image_path" => "img/inner-page-client/pharma-misc-customers/nigdi-pcmc.jpg"
            ),
            "nlc-india" => array(
                "image_title" => "NLC India Ltd",
                "image_path" => "img/inner-page-client/pharma-misc-customers/nlc-india.jpg"
            ),
            "npcil" => array(
                "image_title" => "NPCIL",
                "image_path" => "img/inner-page-client/pharma-misc-customers/npcil.jpg"
            ),
            "ntpc" => array(
                "image_title" => "NTPC",
                "image_path" => "img/inner-page-client/pharma-misc-customers/ntpc.jpg"
            ),
            "nwsdp" => array(
                "image_title" => "NWSDP",
                "image_path" => "img/inner-page-client/pharma-misc-customers/nwsdp.jpg"
            ),
            "ongc" => array(
                "image_title" => "ONGC",
                "image_path" => "img/inner-page-client/pharma-misc-customers/ongc.jpg"
            ),
            "public-health-andra-pradesh" => array(
                "image_title" => "Public Health",
                "image_path" => "img/inner-page-client/pharma-misc-customers/public-health-andra-pradesh.jpg"
            ),
            "rural-water-supply" => array(
                "image_title" => "RWSS",
                "image_path" => "img/inner-page-client/pharma-misc-customers/rural-water-supply.jpg"
            ),
            "satna" => array(
                "image_title" => "Satna Municipal Co.",
                "image_path" => "img/inner-page-client/pharma-misc-customers/satna.jpg"
            ),
            "swsm" => array(
                "image_title" => "SWSM",
                "image_path" => "img/inner-page-client/pharma-misc-customers/swsm.jpg"
            ),
            "up-jal" => array(
                "image_title" => "UP Jal Nigam",
                "image_path" => "img/inner-page-client/pharma-misc-customers/up-jal.jpg"
            ),
            "wapcos" => array(
                "image_title" => "WAPCOS",
                "image_path" => "img/inner-page-client/pharma-misc-customers/wapcos.jpg"
            ),
        ),
    ),
);

## dynamic tab LIST and tab content HTML - START
$tab_list = "";
$tab_content_html = "";

if (!empty($clients_arr)) {

    foreach ($clients_arr as $opt_key => $val_arr) {

        $tab_list .= '<li><i class="fa fa-long-arrow-right"></i> '.$val_arr['tab_title'].' </li>';

        $tab_content_html .= '
        <div class="'.$opt_keys.'">
            <div class="inner-box-shadow">
                <div class="row">';

        if (!empty($val_arr['logos_arr'])) {
            foreach ($val_arr['logos_arr'] as $logo_key => $logo_val_arr) {
                $tab_content_html .= '
                <div class="col-md-3 col-sm-3 col-xs-6 mb-31">
                    <img src="'.$logo_val_arr['image_path'].'" alt="image" class="img-rounded img-fluid single-brand">
                    <h3 class="clienttitle">'.$logo_val_arr['image_title'].'</h3>
                </div>';
            }
        }

        $tab_content_html .= '
                </div>
            </div>
        </div>';
    }
}
## dynamic tab LIST and tab content HTML - END  
?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/clients.jpg" alt="" />
    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Our Clients</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<div class="page-section section-three-columns bg-white padding-top padding-bottom">
    <div class="container">
        <div class="large-6 medium-6 columns mo-animate" data-animate="fadeInLeft">
            <div id="left-tab">
                <ul class="resp-tabs-list">
                    <?php echo $tab_list; ?>
                </ul>
                <!-- tab container -->
                <div class="resp-tabs-container">
                    <?php echo $tab_content_html; ?>
                    <!-- end tab container -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>