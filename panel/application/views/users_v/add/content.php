<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Yeni Kullanıcı Ekle
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("users/save"); ?>" method="post">

                    <div class="form-group">
                        <label>Ad Soyad</label>
                        <input class="form-control" placeholder="Ad Soyad" name="full_name" value="<?php echo isset($form_error) ? set_value("full_name") : ""; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("full_name"); ?></small>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label>E-posta Adresi</label>
                        <input class="form-control" type="email" placeholder="E-posta Adresi" name="email" value="<?php echo isset($form_error) ? set_value("email") : ""; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("email"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Telefon</label>
                        <input class="form-control" type="text" placeholder="Telefon Numarası" name="phone_1" value="<?php echo isset($form_error) ? set_value("phone_1") : ""; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("phone_1"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Şehir</label>
                        <input class="form-control" type="text" placeholder="Şehir" name="sehir" value="<?php echo isset($form_error) ? set_value("sehir") : ""; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("sehir"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Ülke</label>
                    <select class="form-control" name="ulke">
                        <option value="">Ülke</option>
                        <!-- Country -->
                        <option value="AX|Åland Islands">Åland Islands</option>
                        <option value="AF|Afghanistan">Afghanistan</option>
                        <option value="AL|Albania">Albania</option>
                        <option value="DZ|Algeria">Algeria</option>
                        <option value="AD|Andorra">Andorra</option>
                        <option value="AO|Angola">Angola</option>
                        <option value="AI|Anguilla">Anguilla</option>
                        <option value="AQ|Antarctica">Antarctica</option>
                        <option value="AG|Antigua and Barbuda">Antigua and Barbuda</option>
                        <option value="AR|Argentina">Argentina</option>
                        <option value="AM|Armenia">Armenia</option>
                        <option value="AW|Aruba">Aruba</option>
                        <option value="AU|Australia">Australia</option>
                        <option value="AT|Austria">Austria</option>
                        <option value="AZ|Azerbaijan">Azerbaijan</option>
                        <option value="BS|Bahamas">Bahamas</option>
                        <option value="BH|Bahrain">Bahrain</option>
                        <option value="BD|Bangladesh">Bangladesh</option>
                        <option value="BB|Barbados">Barbados</option>
                        <option value="BY|Belarus">Belarus</option>
                        <option value="PW|Belau">Belau</option>
                        <option value="BE|Belgium">Belgium</option>
                        <option value="BZ|Belize">Belize</option>
                        <option value="BJ|Benin">Benin</option>
                        <option value="BM|Bermuda">Bermuda</option>
                        <option value="BT|Bhutan">Bhutan</option>
                        <option value="BO|Bolivia">Bolivia</option>
                        <option value="BQ|Bonaire, Saint Eustatius and Saba">Bonaire, Saint Eustatius and Saba</option>
                        <option value="BA|Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                        <option value="BW|Botswana">Botswana</option>
                        <option value="BV|Bouvet Island">Bouvet Island</option>
                        <option value="BR|Brazil">Brazil</option>
                        <option value="IO|British Indian Ocean Territory">British Indian Ocean Territory</option>
                        <option value="VG|British Virgin Islands">British Virgin Islands</option>
                        <option value="BN|Brunei">Brunei</option>
                        <option value="BG|Bulgaria">Bulgaria</option>
                        <option value="BF|Burkina Faso">Burkina Faso</option>
                        <option value="BI|Burundi">Burundi</option>
                        <option value="KH|Cambodia">Cambodia</option>
                        <option value="CM|Cameroon">Cameroon</option>
                        <option value="CA|Canada">Canada</option>
                        <option value="CV|Cape Verde">Cape Verde</option>
                        <option value="KY|Cayman Islands">Cayman Islands</option>
                        <option value="CF|Central African Republic">Central African Republic</option>
                        <option value="TD|Chad">Chad</option>
                        <option value="CL|Chile">Chile</option>
                        <option value="CN|China">China</option>
                        <option value="CX|Christmas Island">Christmas Island</option>
                        <option value="CC|Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                        <option value="CO|Colombia">Colombia</option>
                        <option value="KM|Comoros">Comoros</option>
                        <option value="CG|Congo (Brazzaville)">Congo (Brazzaville)</option>
                        <option value="CD|Congo (Kinshasa)">Congo (Kinshasa)</option>
                        <option value="CK|Cook Islands">Cook Islands</option>
                        <option value="CR|Costa Rica">Costa Rica</option>
                        <option value="HR|Croatia">Croatia</option>
                        <option value="CU|Cuba">Cuba</option>
                        <option value="CW|CuraÇao">CuraÇao</option>
                        <option value="CY|Cyprus">Cyprus</option>
                        <option value="CZ|Czech Republic">Czech Republic</option>
                        <option value="DK|Denmark">Denmark</option>
                        <option value="DJ|Djibouti">Djibouti</option>
                        <option value="DM|Dominica">Dominica</option>
                        <option value="DO|Dominican Republic">Dominican Republic</option>
                        <option value="EC|Ecuador">Ecuador</option>
                        <option value="EG|Egypt">Egypt</option>
                        <option value="SV|El Salvador">El Salvador</option>
                        <option value="GQ|Equatorial Guinea">Equatorial Guinea</option>
                        <option value="ER|Eritrea">Eritrea</option>
                        <option value="EE|Estonia">Estonia</option>
                        <option value="ET|Ethiopia">Ethiopia</option>
                        <option value="FK|Falkland Islands">Falkland Islands</option>
                        <option value="FO|Faroe Islands">Faroe Islands</option>
                        <option value="FJ|Fiji">Fiji</option>
                        <option value="FI|Finland">Finland</option>
                        <option value="FR|France">France</option>
                        <option value="GF|French Guiana">French Guiana</option>
                        <option value="PF|French Polynesia">French Polynesia</option>
                        <option value="TF|French Southern Territories">French Southern Territories</option>
                        <option value="GA|Gabon">Gabon</option>
                        <option value="GM|Gambia">Gambia</option>
                        <option value="GE|Georgia">Georgia</option>
                        <option value="DE|Germany">Germany</option>
                        <option value="GH|Ghana">Ghana</option>
                        <option value="GI|Gibraltar">Gibraltar</option>
                        <option value="GR|Greece">Greece</option>
                        <option value="GL|Greenland">Greenland</option>
                        <option value="GD|Grenada">Grenada</option>
                        <option value="GP|Guadeloupe">Guadeloupe</option>
                        <option value="GT|Guatemala">Guatemala</option>
                        <option value="GG|Guernsey">Guernsey</option>
                        <option value="GN|Guinea">Guinea</option>
                        <option value="GW|Guinea-Bissau">Guinea-Bissau</option>
                        <option value="GY|Guyana">Guyana</option>
                        <option value="HT|Haiti">Haiti</option>
                        <option value="HM|Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                        <option value="HN|Honduras">Honduras</option>
                        <option value="HK|Hong Kong">Hong Kong</option>
                        <option value="HU|Hungary">Hungary</option>
                        <option value="IS|Iceland">Iceland</option>
                        <option value="IN|India">India</option>
                        <option value="ID|Indonesia">Indonesia</option>
                        <option value="IR|Iran">Iran</option>
                        <option value="IQ|Iraq">Iraq</option>
                        <option value="IM|Isle of Man">Isle of Man</option>
                        <option value="IL|Israel">Israel</option>
                        <option value="IT|Italy">Italy</option>
                        <option value="CI|Ivory Coast">Ivory Coast</option>
                        <option value="JM|Jamaica">Jamaica</option>
                        <option value="JP|Japan">Japan</option>
                        <option value="JE|Jersey">Jersey</option>
                        <option value="JO|Jordan">Jordan</option>
                        <option value="KZ|Kazakhstan">Kazakhstan</option>
                        <option value="KE|Kenya">Kenya</option>
                        <option value="KI|Kiribati">Kiribati</option>
                        <option value="KW|Kuwait">Kuwait</option>
                        <option value="KG|Kyrgyzstan">Kyrgyzstan</option>
                        <option value="LA|Laos">Laos</option>
                        <option value="LV|Latvia">Latvia</option>
                        <option value="LB|Lebanon">Lebanon</option>
                        <option value="LS|Lesotho">Lesotho</option>
                        <option value="LR|Liberia">Liberia</option>
                        <option value="LY|Libya">Libya</option>
                        <option value="LI|Liechtenstein">Liechtenstein</option>
                        <option value="LT|Lithuania">Lithuania</option>
                        <option value="LU|Luxembourg">Luxembourg</option>
                        <option value="MO|Macao S.A.R., China">Macao S.A.R., China</option>
                        <option value="MK|Macedonia">Macedonia</option>
                        <option value="MG|Madagascar">Madagascar</option>
                        <option value="MW|Malawi">Malawi</option>
                        <option value="MY|Malaysia">Malaysia</option>
                        <option value="MV|Maldives">Maldives</option>
                        <option value="ML|Mali">Mali</option>
                        <option value="MT|Malta">Malta</option>
                        <option value="MH|Marshall Islands">Marshall Islands</option>
                        <option value="MQ|Martinique">Martinique</option>
                        <option value="MR|Mauritania">Mauritania</option>
                        <option value="MU|Mauritius">Mauritius</option>
                        <option value="YT|Mayotte">Mayotte</option>
                        <option value="MX|Mexico">Mexico</option>
                        <option value="FM|Micronesia">Micronesia</option>
                        <option value="MD|Moldova">Moldova</option>
                        <option value="MC|Monaco">Monaco</option>
                        <option value="MN|Mongolia">Mongolia</option>
                        <option value="ME|Montenegro">Montenegro</option>
                        <option value="MS|Montserrat">Montserrat</option>
                        <option value="MA|Morocco">Morocco</option>
                        <option value="MZ|Mozambique">Mozambique</option>
                        <option value="MM|Myanmar">Myanmar</option>
                        <option value="NA|Namibia">Namibia</option>
                        <option value="NR|Nauru">Nauru</option>
                        <option value="NP|Nepal">Nepal</option>
                        <option value="NL|Netherlands">Netherlands</option>
                        <option value="AN|Netherlands Antilles">Netherlands Antilles</option>
                        <option value="NC|New Caledonia">New Caledonia</option>
                        <option value="NZ|New Zealand">New Zealand</option>
                        <option value="NI|Nicaragua">Nicaragua</option>
                        <option value="NE|Niger">Niger</option>
                        <option value="NG|Nigeria">Nigeria</option>
                        <option value="NU|Niue">Niue</option>
                        <option value="NF|Norfolk Island">Norfolk Island</option>
                        <option value="KP|North Korea">North Korea</option>
                        <option value="NO|Norway">Norway</option>
                        <option value="OM|Oman">Oman</option>
                        <option value="PK|Pakistan">Pakistan</option>
                        <option value="PS|Palestinian Territory">Palestinian Territory</option>
                        <option value="PA|Panama">Panama</option>
                        <option value="PG|Papua New Guinea">Papua New Guinea</option>
                        <option value="PY|Paraguay">Paraguay</option>
                        <option value="PE|Peru">Peru</option>
                        <option value="PH|Philippines">Philippines</option>
                        <option value="PN|Pitcairn">Pitcairn</option>
                        <option value="PL|Poland">Poland</option>
                        <option value="PT|Portugal">Portugal</option>
                        <option value="QA|Qatar">Qatar</option>
                        <option value="IE|Republic of Ireland">Republic of Ireland</option>
                        <option value="RE|Reunion">Reunion</option>
                        <option value="RO|Romania">Romania</option>
                        <option value="RU|Russia">Russia</option>
                        <option value="RW|Rwanda">Rwanda</option>
                        <option value="ST|São Tomé and Príncipe">São Tomé and Príncipe</option>
                        <option value="BL|Saint Barthélemy">Saint Barthélemy</option>
                        <option value="SH|Saint Helena">Saint Helena</option>
                        <option value="KN|Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                        <option value="LC|Saint Lucia">Saint Lucia</option>
                        <option value="SX|Saint Martin (Dutch part)">Saint Martin (Dutch part)</option>
                        <option value="MF|Saint Martin (French part)">Saint Martin (French part)</option>
                        <option value="PM|Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                        <option value="VC|Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                        <option value="SM|San Marino">San Marino</option>
                        <option value="SA|Saudi Arabia">Saudi Arabia</option>
                        <option value="SN|Senegal">Senegal</option>
                        <option value="RS|Serbia">Serbia</option>
                        <option value="SC|Seychelles">Seychelles</option>
                        <option value="SL|Sierra Leone">Sierra Leone</option>
                        <option value="SG|Singapore">Singapore</option>
                        <option value="SK|Slovakia">Slovakia</option>
                        <option value="SI|Slovenia">Slovenia</option>
                        <option value="SB|Solomon Islands">Solomon Islands</option>
                        <option value="SO|Somalia">Somalia</option>
                        <option value="ZA|South Africa">South Africa</option>
                        <option value="GS|South Georgia/Sandwich Islands">South Georgia/Sandwich Islands</option>
                        <option value="KR|South Korea">South Korea</option>
                        <option value="SS|South Sudan">South Sudan</option>
                        <option value="ES|Spain">Spain</option>
                        <option value="LK|Sri Lanka">Sri Lanka</option>
                        <option value="SD|Sudan">Sudan</option>
                        <option value="SR|Suriname">Suriname</option>
                        <option value="SJ|Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                        <option value="SZ|Swaziland">Swaziland</option>
                        <option value="SE|Sweden">Sweden</option>
                        <option value="CH|Switzerland">Switzerland</option>
                        <option value="SY|Syria">Syria</option>
                        <option value="TW|Taiwan">Taiwan</option>
                        <option value="TJ|Tajikistan">Tajikistan</option>
                        <option value="TZ|Tanzania">Tanzania</option>
                        <option value="TH|Thailand">Thailand</option>
                        <option value="TL|Timor-Leste">Timor-Leste</option>
                        <option value="TG|Togo">Togo</option>
                        <option value="TK|Tokelau">Tokelau</option>
                        <option value="TO|Tonga">Tonga</option>
                        <option value="TT|Trinidad and Tobago">Trinidad and Tobago</option>
                        <option value="TN|Tunisia">Tunisia</option>
                        <option value="TR|Turkey">Turkey</option>
                        <option value="TM|Turkmenistan">Turkmenistan</option>
                        <option value="TC|Turks and Caicos Islands">Turks and Caicos Islands</option>
                        <option value="TV|Tuvalu">Tuvalu</option>
                        <option value="UG|Uganda">Uganda</option>
                        <option value="UA|Ukraine">Ukraine</option>
                        <option value="AE|United Arab Emirates">United Arab Emirates</option>
                        <option value="GB|United Kingdom (UK)">United Kingdom (UK)</option>
                        <option value="US|United States (US)">United States (US)</option>
                        <option value="UY|Uruguay">Uruguay</option>
                        <option value="UZ|Uzbekistan">Uzbekistan</option>
                        <option value="VU|Vanuatu">Vanuatu</option>
                        <option value="VA|Vatican">Vatican</option>
                        <option value="VE|Venezuela">Venezuela</option>
                        <option value="VN|Vietnam">Vietnam</option>
                        <option value="WF|Wallis and Futuna">Wallis and Futuna</option>
                        <option value="EH|Western Sahara">Western Sahara</option>
                        <option value="WS|Western Samoa">Western Samoa</option>
                        <option value="YE|Yemen">Yemen</option>
                        <option value="ZM|Zambia">Zambia</option>
                        <option value="ZW|Zimbabwe">Zimbabwe</option>
                    </select>
                    </div>
                    <div class="form-group">
                        <label>Cinsiyet</label>
                    <select class="form-control" name="cinsiyet">
                        <option value="">Cinsiyet</option>
                        <!-- Cinsiyet -->
                        <option value="1">Kadın</option>
                        <option value="2">Erkek</option>
                        <option value="3">Diğer</option>
                    </select>
                    </div>
                    <div class="form-group">
                        <small>Hakkınızda: </small>
                        <div class="form-group">
                            <textarea id="textarea" class="form-control editor" rows="4" name="description" required="required" placeholder="Hakkınızda Kısa Bilgi"><?php echo isset($form_error) ? set_value("description") : ""; ?></textarea>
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

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("users"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>