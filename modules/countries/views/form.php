<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label>Continent Name</label>
                    <select name="continent_id" class="form-control form-select">
                        <option disabled selected>Select Continent Name </option>
                        <?php
                        $objContinents = Factory::getContinents();
                        $continentsList = $objContinents->getContinentsList();

                        ?>
                        <?php foreach ($continentsList as $Continent) { ?>

                            <option value="<?php echo $Continent['id'];  ?>" <?php echo ($Continent['id'] == $objCountries->getContinent_id() ? 'selected' : '') ?>>
                                <?php echo $Continent['name'];  ?>

                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>LOM Lead</label>
                    <select name="lom_lead_id" class="form-control form-select">
                        <option disabled selected>Select LOM Lead </option>
                        <?php
                        $objLom_leads = Factory::getLom_leads();
                        $Lom_leadsList = $objLom_leads->getLom_leadsList();

                        ?>
                        <?php foreach ($Lom_leadsList as $Lom_leads) { ?>

                            <option value="<?php echo $Lom_leads['id'];  ?>" <?php echo ($Lom_leads['id'] == $objCountries->getLom_lead_id() ? 'selected' : '') ?>>
                                <?php echo $Lom_leads['name'];  ?>

                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>LOM Representative</label>
                    <select name="lom_represitative_id" class="form-control form-select">
                        <option disabled selected>Select LOM Representatives </option>
                        <?php
                        $objLom_represitatives = Factory::getLom_represitatives();
                        $lom_represitativesList = $objLom_represitatives->getLom_represitativesList();

                        ?>
                        <?php foreach ($lom_represitativesList as $Lom_represitatives) { ?>

                            <option value="<?php echo $Lom_represitatives['id'];  ?>" <?php echo ($Lom_represitatives['id'] == $objCountries->getLom_represitative_id() ? 'selected' : '') ?>>
                                <?php echo $Lom_represitatives['name'];  ?>

                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label class="form-label">Country Name:* &nbsp;</label>
                    <input type="text" name="country_name" value="<?php echo $objCountries->getCountry_name(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label class="form-label">Country Code: * &nbsp;</label>
                    <input type="text" name="country_code" value="<?php echo $objCountries->getCountry_code(); ?>" class="form-control" />
                </div>
            </div>


            <div class="col-md-3">
                <div class="form-group mb-3">
                    <label class="form-label">Sort Order: * &nbsp;</label>
                    <input type="text" name="sort_order" value="<?php echo $objCountries->getSort_order(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objCountries->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <?php if ($dxa != "profile") { ?>
                <a href="<?php echo Redirect::getLink("countries", "back", "list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                continent_id: "required",
                lom_lead_id: "required",
                lom_represitative_id: "required",
                country_name: "required",
                country_code: "required",
                sort_order: "required",


            },
            messages: {

                
                continent_id: "Please Select Continent",
                lom_lead_id: "Please Select Lom Lead",
                lom_represitative_id: "Please Select Lom Represitative",
                country_name: "Please enter Country Name",
                country_code: "Please enter Country Code",
                sort_order: "Please enter Sort Order"


            },

        });
    });
</script>