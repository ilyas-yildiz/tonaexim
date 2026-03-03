<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?php echo "<b>$item->full_name</b> kaydını düzenliyorsunuz"; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("users/update/$item->id"); ?>" method="post">
                    <div class="form-group">
                        <label>Ad Soyad</label>
                        <input class="form-control" placeholder="Ad Soyad" name="full_name" value="<?php echo isset($form_error) ? set_value("full_name") : $item->full_name; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("full_name"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>E-posta Adresi</label>
                        <input class="form-control" type="email" placeholder="E-posta Adresi" name="email" value="<?php echo isset($form_error) ? set_value("email") : $item->email; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("email"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>Telefon</label>
                        <input class="form-control" type="text" placeholder="Telefon Numarası" name="phone_1" value="<?php echo isset($form_error) ? set_value("phone_1") : $item->phone_1; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("phone_1"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Şehir</label>
                        <input class="form-control" type="text" placeholder="Şehir" name="sehir" value="<?php echo isset($form_error) ? set_value("sehir") : $item->sehir; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("sehir"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Ülke</label>
                        <select class="form-control" name="ulke">
                            <option value="">Ülke</option>
                            <!-- Country -->
                            <option <?= $item->ulke == "AX" ? "selected" : ""; ?> value="AX|Åland Islands">Åland Islands</option>
                            <option <?= $item->ulke == "AF" ? "selected" : ""; ?> value="AF|Afghanistan">Afghanistan</option>
                            <option <?= $item->ulke == "AL" ? "selected" : ""; ?> value="AL|Albania">Albania</option>
                            <option <?= $item->ulke == "DZ" ? "selected" : ""; ?> value="DZ|Algeria">Algeria</option>
                            <option <?= $item->ulke == "AD" ? "selected" : ""; ?> value="AD|Andorra">Andorra</option>
                            <option <?= $item->ulke == "AO" ? "selected" : ""; ?> value="AO|Angola">Angola</option>
                            <option <?= $item->ulke == "AI" ? "selected" : ""; ?> value="AI|Anguilla">Anguilla</option>
                            <option <?= $item->ulke == "AQ" ? "selected" : ""; ?> value="AQ|Antarctica">Antarctica</option>
                            <option <?= $item->ulke == "AG" ? "selected" : ""; ?> value="AG|Antigua and Barbuda">Antigua and Barbuda</option>
                            <option <?= $item->ulke == "AR" ? "selected" : ""; ?> value="AR|Argentina">Argentina</option>
                            <option <?= $item->ulke == "AM" ? "selected" : ""; ?> value="AM|Armenia">Armenia</option>
                            <option <?= $item->ulke == "AW" ? "selected" : ""; ?> value="AW|Aruba">Aruba</option>
                            <option <?= $item->ulke == "AU" ? "selected" : ""; ?> value="AU|Australia">Australia</option>
                            <option <?= $item->ulke == "AT" ? "selected" : ""; ?> value="AT|Austria">Austria</option>
                            <option <?= $item->ulke == "AZ" ? "selected" : ""; ?> value="AZ|Azerbaijan">Azerbaijan</option>
                            <option <?= $item->ulke == "BS" ? "selected" : ""; ?> value="BS|Bahamas">Bahamas</option>
                            <option <?= $item->ulke == "BH" ? "selected" : ""; ?> value="BH|Bahrain">Bahrain</option>
                            <option <?= $item->ulke == "BD" ? "selected" : ""; ?> value="BD|Bangladesh">Bangladesh</option>
                            <option <?= $item->ulke == "BB" ? "selected" : ""; ?> value="BB|Barbados">Barbados</option>
                            <option <?= $item->ulke == "BY" ? "selected" : ""; ?> value="BY|Belarus">Belarus</option>
                            <option <?= $item->ulke == "PW" ? "selected" : ""; ?> value="PW|Belau">Belau</option>
                            <option <?= $item->ulke == "BE" ? "selected" : ""; ?> value="BE|Belgium">Belgium</option>
                            <option <?= $item->ulke == "BZ" ? "selected" : ""; ?> value="BZ|Belize">Belize</option>
                            <option <?= $item->ulke == "BJ" ? "selected" : ""; ?> value="BJ|Benin">Benin</option>
                            <option <?= $item->ulke == "BM" ? "selected" : ""; ?> value="BM|Bermuda">Bermuda</option>
                            <option <?= $item->ulke == "BT" ? "selected" : ""; ?> value="BT|Bhutan">Bhutan</option>
                            <option <?= $item->ulke == "BO" ? "selected" : ""; ?> value="BO|Bolivia">Bolivia</option>
                            <option <?= $item->ulke == "BQ" ? "selected" : ""; ?> value="BQ|Bonaire, Saint Eustatius and Saba">Bonaire, Saint Eustatius and Saba</option>
                            <option <?= $item->ulke == "BA" ? "selected" : ""; ?> value="BA|Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                            <option <?= $item->ulke == "BW" ? "selected" : ""; ?> value="BW|Botswana">Botswana</option>
                            <option <?= $item->ulke == "BV" ? "selected" : ""; ?> value="BV|Bouvet Island">Bouvet Island</option>
                            <option <?= $item->ulke == "BR" ? "selected" : ""; ?> value="BR|Brazil">Brazil</option>
                            <option <?= $item->ulke == "IO" ? "selected" : ""; ?> value="IO|British Indian Ocean Territory">British Indian Ocean Territory</option>
                            <option <?= $item->ulke == "VG" ? "selected" : ""; ?> value="VG|British Virgin Islands">British Virgin Islands</option>
                            <option <?= $item->ulke == "BN" ? "selected" : ""; ?> value="BN|Brunei">Brunei</option>
                            <option <?= $item->ulke == "BG" ? "selected" : ""; ?> value="BG|Bulgaria">Bulgaria</option>
                            <option <?= $item->ulke == "BF" ? "selected" : ""; ?> value="BF|Burkina Faso">Burkina Faso</option>
                            <option <?= $item->ulke == "BI" ? "selected" : ""; ?> value="BI|Burundi">Burundi</option>
                            <option <?= $item->ulke == "KH" ? "selected" : ""; ?> value="KH|Cambodia">Cambodia</option>
                            <option <?= $item->ulke == "CM" ? "selected" : ""; ?> value="CM|Cameroon">Cameroon</option>
                            <option <?= $item->ulke == "CA" ? "selected" : ""; ?> value="CA|Canada">Canada</option>
                            <option <?= $item->ulke == "CV" ? "selected" : ""; ?> value="CV|Cape Verde">Cape Verde</option>
                            <option <?= $item->ulke == "KY" ? "selected" : ""; ?> value="KY|Cayman Islands">Cayman Islands</option>
                            <option <?= $item->ulke == "CF" ? "selected" : ""; ?> value="CF|Central African Republic">Central African Republic</option>
                            <option <?= $item->ulke == "TD" ? "selected" : ""; ?> value="TD|Chad">Chad</option>
                            <option <?= $item->ulke == "CL" ? "selected" : ""; ?> value="CL|Chile">Chile</option>
                            <option <?= $item->ulke == "CN" ? "selected" : ""; ?> value="CN|China">China</option>
                            <option <?= $item->ulke == "CX" ? "selected" : ""; ?> value="CX|Christmas Island">Christmas Island</option>
                            <option <?= $item->ulke == "CC" ? "selected" : ""; ?> value="CC|Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                            <option <?= $item->ulke == "CO" ? "selected" : ""; ?> value="CO|Colombia">Colombia</option>
                            <option <?= $item->ulke == "KM" ? "selected" : ""; ?> value="KM|Comoros">Comoros</option>
                            <option <?= $item->ulke == "CG" ? "selected" : ""; ?> value="CG|Congo (Brazzaville)">Congo (Brazzaville)</option>
                            <option <?= $item->ulke == "CD" ? "selected" : ""; ?> value="CD|Congo (Kinshasa)">Congo (Kinshasa)</option>
                            <option <?= $item->ulke == "CK" ? "selected" : ""; ?> value="CK|Cook Islands">Cook Islands</option>
                            <option <?= $item->ulke == "CR" ? "selected" : ""; ?> value="CR|Costa Rica">Costa Rica</option>
                            <option <?= $item->ulke == "HR" ? "selected" : ""; ?> value="HR|Croatia">Croatia</option>
                            <option <?= $item->ulke == "CU" ? "selected" : ""; ?> value="CU|Cuba">Cuba</option>
                            <option <?= $item->ulke == "CW" ? "selected" : ""; ?> value="CW|CuraÇao">CuraÇao</option>
                            <option <?= $item->ulke == "CY" ? "selected" : ""; ?> value="CY|Cyprus">Cyprus</option>
                            <option <?= $item->ulke == "CZ" ? "selected" : ""; ?> value="CZ|Czech Republic">Czech Republic</option>
                            <option <?= $item->ulke == "DK" ? "selected" : ""; ?> value="DK|Denmark">Denmark</option>
                            <option <?= $item->ulke == "DJ" ? "selected" : ""; ?> value="DJ|Djibouti">Djibouti</option>
                            <option <?= $item->ulke == "DM" ? "selected" : ""; ?> value="DM|Dominica">Dominica</option>
                            <option <?= $item->ulke == "DO" ? "selected" : ""; ?> value="DO|Dominican Republic">Dominican Republic</option>
                            <option <?= $item->ulke == "EC" ? "selected" : ""; ?> value="EC|Ecuador">Ecuador</option>
                            <option <?= $item->ulke == "EG" ? "selected" : ""; ?> value="EG|Egypt">Egypt</option>
                            <option <?= $item->ulke == "SV" ? "selected" : ""; ?> value="SV|El Salvador">El Salvador</option>
                            <option <?= $item->ulke == "GQ" ? "selected" : ""; ?> value="GQ|Equatorial Guinea">Equatorial Guinea</option>
                            <option <?= $item->ulke == "ER" ? "selected" : ""; ?> value="ER|Eritrea">Eritrea</option>
                            <option <?= $item->ulke == "EE" ? "selected" : ""; ?> value="EE|Estonia">Estonia</option>
                            <option <?= $item->ulke == "ET" ? "selected" : ""; ?> value="ET|Ethiopia">Ethiopia</option>
                            <option <?= $item->ulke == "FK" ? "selected" : ""; ?> value="FK|Falkland Islands">Falkland Islands</option>
                            <option <?= $item->ulke == "FO" ? "selected" : ""; ?> value="FO|Faroe Islands">Faroe Islands</option>
                            <option <?= $item->ulke == "FJ" ? "selected" : ""; ?> value="FJ|Fiji">Fiji</option>
                            <option <?= $item->ulke == "FI" ? "selected" : ""; ?> value="FI|Finland">Finland</option>
                            <option <?= $item->ulke == "FR" ? "selected" : ""; ?> value="FR|France">France</option>
                            <option <?= $item->ulke == "GF" ? "selected" : ""; ?> value="GF|French Guiana">French Guiana</option>
                            <option <?= $item->ulke == "PF" ? "selected" : ""; ?> value="PF|French Polynesia">French Polynesia</option>
                            <option <?= $item->ulke == "TF" ? "selected" : ""; ?> value="TF|French Southern Territories">French Southern Territories</option>
                            <option <?= $item->ulke == "GA" ? "selected" : ""; ?> value="GA|Gabon">Gabon</option>
                            <option <?= $item->ulke == "GM" ? "selected" : ""; ?> value="GM|Gambia">Gambia</option>
                            <option <?= $item->ulke == "GE" ? "selected" : ""; ?> value="GE|Georgia">Georgia</option>
                            <option <?= $item->ulke == "DE" ? "selected" : ""; ?> value="DE|Germany">Germany</option>
                            <option <?= $item->ulke == "GH" ? "selected" : ""; ?> value="GH|Ghana">Ghana</option>
                            <option <?= $item->ulke == "GI" ? "selected" : ""; ?> value="GI|Gibraltar">Gibraltar</option>
                            <option <?= $item->ulke == "GR" ? "selected" : ""; ?> value="GR|Greece">Greece</option>
                            <option <?= $item->ulke == "GL" ? "selected" : ""; ?> value="GL|Greenland">Greenland</option>
                            <option <?= $item->ulke == "GD" ? "selected" : ""; ?> value="GD|Grenada">Grenada</option>
                            <option <?= $item->ulke == "GP" ? "selected" : ""; ?> value="GP|Guadeloupe">Guadeloupe</option>
                            <option <?= $item->ulke == "GT" ? "selected" : ""; ?> value="GT|Guatemala">Guatemala</option>
                            <option <?= $item->ulke == "GG" ? "selected" : ""; ?> value="GG|Guernsey">Guernsey</option>
                            <option <?= $item->ulke == "GN" ? "selected" : ""; ?> value="GN|Guinea">Guinea</option>
                            <option <?= $item->ulke == "GW" ? "selected" : ""; ?> value="GW|Guinea-Bissau">Guinea-Bissau</option>
                            <option <?= $item->ulke == "GY" ? "selected" : ""; ?> value="GY|Guyana">Guyana</option>
                            <option <?= $item->ulke == "HT" ? "selected" : ""; ?> value="HT|Haiti">Haiti</option>
                            <option <?= $item->ulke == "HM" ? "selected" : ""; ?> value="HM|Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                            <option <?= $item->ulke == "HN" ? "selected" : ""; ?> value="HN|Honduras">Honduras</option>
                            <option <?= $item->ulke == "HK" ? "selected" : ""; ?> value="HK|Hong Kong">Hong Kong</option>
                            <option <?= $item->ulke == "HU" ? "selected" : ""; ?> value="HU|Hungary">Hungary</option>
                            <option <?= $item->ulke == "IS" ? "selected" : ""; ?> value="IS|Iceland">Iceland</option>
                            <option <?= $item->ulke == "IN" ? "selected" : ""; ?> value="IN|India">India</option>
                            <option <?= $item->ulke == "ID" ? "selected" : ""; ?> value="ID|Indonesia">Indonesia</option>
                            <option <?= $item->ulke == "IR" ? "selected" : ""; ?> value="IR|Iran">Iran</option>
                            <option <?= $item->ulke == "IQ" ? "selected" : ""; ?> value="IQ|Iraq">Iraq</option>
                            <option <?= $item->ulke == "IM" ? "selected" : ""; ?> value="IM|Isle of Man">Isle of Man</option>
                            <option <?= $item->ulke == "IL" ? "selected" : ""; ?> value="IL|Israel">Israel</option>
                            <option <?= $item->ulke == "IT" ? "selected" : ""; ?> value="IT|Italy">Italy</option>
                            <option <?= $item->ulke == "CI" ? "selected" : ""; ?> value="CI|Ivory Coast">Ivory Coast</option>
                            <option <?= $item->ulke == "JM" ? "selected" : ""; ?> value="JM|Jamaica">Jamaica</option>
                            <option <?= $item->ulke == "JP" ? "selected" : ""; ?> value="JP|Japan">Japan</option>
                            <option <?= $item->ulke == "JE" ? "selected" : ""; ?> value="JE|Jersey">Jersey</option>
                            <option <?= $item->ulke == "JO" ? "selected" : ""; ?> value="JO|Jordan">Jordan</option>
                            <option <?= $item->ulke == "KZ" ? "selected" : ""; ?> value="KZ|Kazakhstan">Kazakhstan</option>
                            <option <?= $item->ulke == "KE" ? "selected" : ""; ?> value="KE|Kenya">Kenya</option>
                            <option <?= $item->ulke == "KI" ? "selected" : ""; ?> value="KI|Kiribati">Kiribati</option>
                            <option <?= $item->ulke == "KW" ? "selected" : ""; ?> value="KW|Kuwait">Kuwait</option>
                            <option <?= $item->ulke == "KG" ? "selected" : ""; ?> value="KG|Kyrgyzstan">Kyrgyzstan</option>
                            <option <?= $item->ulke == "LA" ? "selected" : ""; ?> value="LA|Laos">Laos</option>
                            <option <?= $item->ulke == "LV" ? "selected" : ""; ?> value="LV|Latvia">Latvia</option>
                            <option <?= $item->ulke == "LB" ? "selected" : ""; ?> value="LB|Lebanon">Lebanon</option>
                            <option <?= $item->ulke == "LS" ? "selected" : ""; ?> value="LS|Lesotho">Lesotho</option>
                            <option <?= $item->ulke == "LR" ? "selected" : ""; ?> value="LR|Liberia">Liberia</option>
                            <option <?= $item->ulke == "LY" ? "selected" : ""; ?> value="LY|Libya">Libya</option>
                            <option <?= $item->ulke == "LI" ? "selected" : ""; ?> value="LI|Liechtenstein">Liechtenstein</option>
                            <option <?= $item->ulke == "LT" ? "selected" : ""; ?> value="LT|Lithuania">Lithuania</option>
                            <option <?= $item->ulke == "LU" ? "selected" : ""; ?> value="LU|Luxembourg">Luxembourg</option>
                            <option <?= $item->ulke == "MO" ? "selected" : ""; ?> value="MO|Macao S.A.R., China">Macao S.A.R., China</option>
                            <option <?= $item->ulke == "MK" ? "selected" : ""; ?> value="MK|Macedonia">Macedonia</option>
                            <option <?= $item->ulke == "MG" ? "selected" : ""; ?> value="MG|Madagascar">Madagascar</option>
                            <option <?= $item->ulke == "MW" ? "selected" : ""; ?> value="MW|Malawi">Malawi</option>
                            <option <?= $item->ulke == "MY" ? "selected" : ""; ?> value="MY|Malaysia">Malaysia</option>
                            <option <?= $item->ulke == "MV" ? "selected" : ""; ?> value="MV|Maldives">Maldives</option>
                            <option <?= $item->ulke == "ML" ? "selected" : ""; ?> value="ML|Mali">Mali</option>
                            <option <?= $item->ulke == "MT" ? "selected" : ""; ?> value="MT|Malta">Malta</option>
                            <option <?= $item->ulke == "MH" ? "selected" : ""; ?> value="MH|Marshall Islands">Marshall Islands</option>
                            <option <?= $item->ulke == "MQ" ? "selected" : ""; ?> value="MQ|Martinique">Martinique</option>
                            <option <?= $item->ulke == "MR" ? "selected" : ""; ?> value="MR|Mauritania">Mauritania</option>
                            <option <?= $item->ulke == "MU" ? "selected" : ""; ?> value="MU|Mauritius">Mauritius</option>
                            <option <?= $item->ulke == "YT" ? "selected" : ""; ?> value="YT|Mayotte">Mayotte</option>
                            <option <?= $item->ulke == "MX" ? "selected" : ""; ?> value="MX|Mexico">Mexico</option>
                            <option <?= $item->ulke == "FM" ? "selected" : ""; ?> value="FM|Micronesia">Micronesia</option>
                            <option <?= $item->ulke == "MD" ? "selected" : ""; ?> value="MD|Moldova">Moldova</option>
                            <option <?= $item->ulke == "MC" ? "selected" : ""; ?> value="MC|Monaco">Monaco</option>
                            <option <?= $item->ulke == "MN" ? "selected" : ""; ?> value="MN|Mongolia">Mongolia</option>
                            <option <?= $item->ulke == "ME" ? "selected" : ""; ?> value="ME|Montenegro">Montenegro</option>
                            <option <?= $item->ulke == "MS" ? "selected" : ""; ?> value="MS|Montserrat">Montserrat</option>
                            <option <?= $item->ulke == "MA" ? "selected" : ""; ?> value="MA|Morocco">Morocco</option>
                            <option <?= $item->ulke == "MZ" ? "selected" : ""; ?> value="MZ|Mozambique">Mozambique</option>
                            <option <?= $item->ulke == "MM" ? "selected" : ""; ?> value="MM|Myanmar">Myanmar</option>
                            <option <?= $item->ulke == "NA" ? "selected" : ""; ?> value="NA|Namibia">Namibia</option>
                            <option <?= $item->ulke == "NR" ? "selected" : ""; ?> value="NR|Nauru">Nauru</option>
                            <option <?= $item->ulke == "NP" ? "selected" : ""; ?> value="NP|Nepal">Nepal</option>
                            <option <?= $item->ulke == "NL" ? "selected" : ""; ?> value="NL|Netherlands">Netherlands</option>
                            <option <?= $item->ulke == "AN" ? "selected" : ""; ?> value="AN|Netherlands Antilles">Netherlands Antilles</option>
                            <option <?= $item->ulke == "NC" ? "selected" : ""; ?> value="NC|New Caledonia">New Caledonia</option>
                            <option <?= $item->ulke == "NZ" ? "selected" : ""; ?> value="NZ|New Zealand">New Zealand</option>
                            <option <?= $item->ulke == "NI" ? "selected" : ""; ?> value="NI|Nicaragua">Nicaragua</option>
                            <option <?= $item->ulke == "NE" ? "selected" : ""; ?> value="NE|Niger">Niger</option>
                            <option <?= $item->ulke == "NG" ? "selected" : ""; ?> value="NG|Nigeria">Nigeria</option>
                            <option <?= $item->ulke == "NU" ? "selected" : ""; ?> value="NU|Niue">Niue</option>
                            <option <?= $item->ulke == "NF" ? "selected" : ""; ?> value="NF|Norfolk Island">Norfolk Island</option>
                            <option <?= $item->ulke == "KP" ? "selected" : ""; ?> value="KP|North Korea">North Korea</option>
                            <option <?= $item->ulke == "NO" ? "selected" : ""; ?> value="NO|Norway">Norway</option>
                            <option <?= $item->ulke == "OM" ? "selected" : ""; ?> value="OM|Oman">Oman</option>
                            <option <?= $item->ulke == "PK" ? "selected" : ""; ?> value="PK|Pakistan">Pakistan</option>
                            <option <?= $item->ulke == "PS" ? "selected" : ""; ?> value="PS|Palestinian Territory">Palestinian Territory</option>
                            <option <?= $item->ulke == "PA" ? "selected" : ""; ?> value="PA|Panama">Panama</option>
                            <option <?= $item->ulke == "PG" ? "selected" : ""; ?> value="PG|Papua New Guinea">Papua New Guinea</option>
                            <option <?= $item->ulke == "PY" ? "selected" : ""; ?> value="PY|Paraguay">Paraguay</option>
                            <option <?= $item->ulke == "PE" ? "selected" : ""; ?> value="PE|Peru">Peru</option>
                            <option <?= $item->ulke == "PH" ? "selected" : ""; ?> value="PH|Philippines">Philippines</option>
                            <option <?= $item->ulke == "PN" ? "selected" : ""; ?> value="PN|Pitcairn">Pitcairn</option>
                            <option <?= $item->ulke == "PL" ? "selected" : ""; ?> value="PL|Poland">Poland</option>
                            <option <?= $item->ulke == "PT" ? "selected" : ""; ?> value="PT|Portugal">Portugal</option>
                            <option <?= $item->ulke == "QA" ? "selected" : ""; ?> value="QA|Qatar">Qatar</option>
                            <option <?= $item->ulke == "IE" ? "selected" : ""; ?> value="IE|Republic of Ireland">Republic of Ireland</option>
                            <option <?= $item->ulke == "RE" ? "selected" : ""; ?> value="RE|Reunion">Reunion</option>
                            <option <?= $item->ulke == "RO" ? "selected" : ""; ?> value="RO|Romania">Romania</option>
                            <option <?= $item->ulke == "RU" ? "selected" : ""; ?> value="RU|Russia">Russia</option>
                            <option <?= $item->ulke == "RW" ? "selected" : ""; ?> value="RW|Rwanda">Rwanda</option>
                            <option <?= $item->ulke == "ST" ? "selected" : ""; ?> value="ST|São Tomé and Príncipe">São Tomé and Príncipe</option>
                            <option <?= $item->ulke == "BL" ? "selected" : ""; ?> value="BL|Saint Barthélemy">Saint Barthélemy</option>
                            <option <?= $item->ulke == "SH" ? "selected" : ""; ?> value="SH|Saint Helena">Saint Helena</option>
                            <option <?= $item->ulke == "KN" ? "selected" : ""; ?> value="KN|Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                            <option <?= $item->ulke == "LC" ? "selected" : ""; ?> value="LC|Saint Lucia">Saint Lucia</option>
                            <option <?= $item->ulke == "SX" ? "selected" : ""; ?> value="SX|Saint Martin (Dutch part)">Saint Martin (Dutch part)</option>
                            <option <?= $item->ulke == "MF" ? "selected" : ""; ?> value="MF|Saint Martin (French part)">Saint Martin (French part)</option>
                            <option <?= $item->ulke == "PM" ? "selected" : ""; ?> value="PM|Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                            <option <?= $item->ulke == "VC" ? "selected" : ""; ?> value="VC|Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                            <option <?= $item->ulke == "SM" ? "selected" : ""; ?> value="SM|San Marino">San Marino</option>
                            <option <?= $item->ulke == "SA" ? "selected" : ""; ?> value="SA|Saudi Arabia">Saudi Arabia</option>
                            <option <?= $item->ulke == "SN" ? "selected" : ""; ?> value="SN|Senegal">Senegal</option>
                            <option <?= $item->ulke == "RS" ? "selected" : ""; ?> value="RS|Serbia">Serbia</option>
                            <option <?= $item->ulke == "SC" ? "selected" : ""; ?> value="SC|Seychelles">Seychelles</option>
                            <option <?= $item->ulke == "SL" ? "selected" : ""; ?> value="SL|Sierra Leone">Sierra Leone</option>
                            <option <?= $item->ulke == "SG" ? "selected" : ""; ?> value="SG|Singapore">Singapore</option>
                            <option <?= $item->ulke == "SK" ? "selected" : ""; ?> value="SK|Slovakia">Slovakia</option>
                            <option <?= $item->ulke == "SI" ? "selected" : ""; ?> value="SI|Slovenia">Slovenia</option>
                            <option <?= $item->ulke == "SB" ? "selected" : ""; ?> value="SB|Solomon Islands">Solomon Islands</option>
                            <option <?= $item->ulke == "SO" ? "selected" : ""; ?> value="SO|Somalia">Somalia</option>
                            <option <?= $item->ulke == "ZA" ? "selected" : ""; ?> value="ZA|South Africa">South Africa</option>
                            <option <?= $item->ulke == "GS" ? "selected" : ""; ?> value="GS|South Georgia/Sandwich Islands">South Georgia/Sandwich Islands</option>
                            <option <?= $item->ulke == "KR" ? "selected" : ""; ?> value="KR|South Korea">South Korea</option>
                            <option <?= $item->ulke == "SS" ? "selected" : ""; ?> value="SS|South Sudan">South Sudan</option>
                            <option <?= $item->ulke == "ES" ? "selected" : ""; ?> value="ES|Spain">Spain</option>
                            <option <?= $item->ulke == "LK" ? "selected" : ""; ?> value="LK|Sri Lanka">Sri Lanka</option>
                            <option <?= $item->ulke == "SD" ? "selected" : ""; ?> value="SD|Sudan">Sudan</option>
                            <option <?= $item->ulke == "SR" ? "selected" : ""; ?> value="SR|Suriname">Suriname</option>
                            <option <?= $item->ulke == "SJ" ? "selected" : ""; ?> value="SJ|Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                            <option <?= $item->ulke == "SZ" ? "selected" : ""; ?> value="SZ|Swaziland">Swaziland</option>
                            <option <?= $item->ulke == "SE" ? "selected" : ""; ?> value="SE|Sweden">Sweden</option>
                            <option <?= $item->ulke == "CH" ? "selected" : ""; ?> value="CH|Switzerland">Switzerland</option>
                            <option <?= $item->ulke == "SY" ? "selected" : ""; ?> value="SY|Syria">Syria</option>
                            <option <?= $item->ulke == "TW" ? "selected" : ""; ?> value="TW|Taiwan">Taiwan</option>
                            <option <?= $item->ulke == "TJ" ? "selected" : ""; ?> value="TJ|Tajikistan">Tajikistan</option>
                            <option <?= $item->ulke == "TZ" ? "selected" : ""; ?> value="TZ|Tanzania">Tanzania</option>
                            <option <?= $item->ulke == "TH" ? "selected" : ""; ?> value="TH|Thailand">Thailand</option>
                            <option <?= $item->ulke == "TL" ? "selected" : ""; ?> value="TL|Timor-Leste">Timor-Leste</option>
                            <option <?= $item->ulke == "TG" ? "selected" : ""; ?> value="TG|Togo">Togo</option>
                            <option <?= $item->ulke == "TK" ? "selected" : ""; ?> value="TK|Tokelau">Tokelau</option>
                            <option <?= $item->ulke == "TO" ? "selected" : ""; ?> value="TO|Tonga">Tonga</option>
                            <option <?= $item->ulke == "TT" ? "selected" : ""; ?> value="TT|Trinidad and Tobago">Trinidad and Tobago</option>
                            <option <?= $item->ulke == "TN" ? "selected" : ""; ?> value="TN|Tunisia">Tunisia</option>
                            <option <?= $item->ulke == "TR" ? "selected" : ""; ?> value="TR|Turkey">Turkey</option>
                            <option <?= $item->ulke == "TM" ? "selected" : ""; ?> value="TM|Turkmenistan">Turkmenistan</option>
                            <option <?= $item->ulke == "TC" ? "selected" : ""; ?> value="TC|Turks and Caicos Islands">Turks and Caicos Islands</option>
                            <option <?= $item->ulke == "TV" ? "selected" : ""; ?> value="TV|Tuvalu">Tuvalu</option>
                            <option <?= $item->ulke == "UG" ? "selected" : ""; ?> value="UG|Uganda">Uganda</option>
                            <option <?= $item->ulke == "UA" ? "selected" : ""; ?> value="UA|Ukraine">Ukraine</option>
                            <option <?= $item->ulke == "AE" ? "selected" : ""; ?> value="AE|United Arab Emirates">United Arab Emirates</option>
                            <option <?= $item->ulke == "GB" ? "selected" : ""; ?> value="GB|United Kingdom (UK)">United Kingdom (UK)</option>
                            <option <?= $item->ulke == "US" ? "selected" : ""; ?> value="US|United States (US)">United States (US)</option>
                            <option <?= $item->ulke == "UY" ? "selected" : ""; ?> value="UY|Uruguay">Uruguay</option>
                            <option <?= $item->ulke == "UZ" ? "selected" : ""; ?> value="UZ|Uzbekistan">Uzbekistan</option>
                            <option <?= $item->ulke == "VU" ? "selected" : ""; ?> value="VU|Vanuatu">Vanuatu</option>
                            <option <?= $item->ulke == "VA" ? "selected" : ""; ?> value="VA|Vatican">Vatican</option>
                            <option <?= $item->ulke == "VE" ? "selected" : ""; ?> value="VE|Venezuela">Venezuela</option>
                            <option <?= $item->ulke == "VN" ? "selected" : ""; ?> value="VN|Vietnam">Vietnam</option>
                            <option <?= $item->ulke == "WF" ? "selected" : ""; ?> value="WF|Wallis and Futuna">Wallis and Futuna</option>
                            <option <?= $item->ulke == "EH" ? "selected" : ""; ?> value="EH|Western Sahara">Western Sahara</option>
                            <option <?= $item->ulke == "WS" ? "selected" : ""; ?> value="WS|Western Samoa">Western Samoa</option>
                            <option <?= $item->ulke == "YE" ? "selected" : ""; ?> value="YE|Yemen">Yemen</option>
                            <option <?= $item->ulke == "ZM" ? "selected" : ""; ?> value="ZM|Zambia">Zambia</option>
                            <option <?= $item->ulke == "ZW" ? "selected" : ""; ?> value="ZW|Zimbabwe">Zimbabwe</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cinsiyet</label>
                        <select class="form-control" name="cinsiyet">
                            <option value="" selected="selected">Cinsiyet</option>
                            <!-- Cinsiyet -->
                            <option value="1" <?= ($item->cinsiyet == 1) ? "selected" : ""; ?>>Kadın</option>
                            <option value="2" <?= ($item->cinsiyet == 2) ? "selected" : ""; ?>>Erkek</option>
                            <option value="3" <?= ($item->cinsiyet == 3) ? "selected" : ""; ?>>Diğer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <small>Hakkınızda: </small>
                        <div class="form-group">
                            <textarea id="textarea" class="form-control editor" rows="4" name="description" required="required" placeholder="Hakkınızda Kısa Bilgi"><?php echo isset($form_error) ? set_value("description") : $item->description; ?></textarea>
                            <?php if(isset($form_error)){ ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("description"); ?></small>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Şifre</label>
                        <input class="form-control" type="password" placeholder="Şifre" name="password">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("password"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>Şifre Tekrar</label>
                        <input class="form-control" type="password" placeholder="Şifre Tekrar" name="re_password">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("re_password"); ?></small>
                        <?php } ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                    <a href="<?php echo base_url("users"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>