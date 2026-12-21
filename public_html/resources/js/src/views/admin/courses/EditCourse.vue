<template>
    <vx-card>
        <div class="vx-row">
            <div class="vx-col md:w-3/4 sm:w-3/4 w-full">
                <vs-button
                    icon-pack="feather"
                    icon="icon-arrow-left"
                    @click="$router.go(-1)"
                    >Back to Course Listings</vs-button
                >
            </div>
            <div class="vx-col md:w-1/4 sm:w-1/4 w-full text-right">
                <vs-button
                    class="float-right button-with-loading"
                    @click.prevent="saveCourse()"
                    >Update Course</vs-button
                >
            </div>
        </div>
        <ValidationObserver ref="form">
            <form>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Title"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-input
                                class="w-full"
                                label="Course Title"
                                v-model="form.title"
                            />
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>

                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Qualification"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-input
                                type="text"
                                class="w-full"
                                label="Qualification"
                                v-model="form.qualification"
                            />
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4 ">
                        <ValidationProvider
                            name="Select University/Institute"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.university_id"
                                class="w-full select-large"
                                label="Select University/Institute"
                                placeholder="Select University/Institute"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="item.id"
                                    :text="item.title"
                                    v-for="(item, index) in universities"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Next Start Date"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <label class="vs-select--label"
                                >Next Start Date</label
                            >
                            <flat-pickr
                                class="w-full"
                                placeholder="Next Start Date"
                                v-model="form.start_date"
                                :config="configFromdateTimePicker"
                            />
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/4 w-full mt-4 ">
                        <ValidationProvider
                            name="Category"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.category_id"
                                class="w-full select-large "
                                label="Select Category"
                                placeholder="Select Category"
                                autocomplete
                                v-on:change="getSubCategories"
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="category.id"
                                    :text="category.title"
                                    v-for="(category, index) in categories"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <ValidationProvider
                            name="Subcategory"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.subcategory_id"
                                class="w-full select-large"
                                label="Select SubCategory"
                                placeholder="Select SubCategory"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="subcategory.id"
                                    :text="subcategory.title"
                                    v-for="(subcategory, index) in subcategories"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <vs-select
                            label="Select Study Level"
                            v-model="form.study_level_id"
                            class="w-full select-large"
                            placeholder="Select Study Level"
                            autocomplete
                        >
                            <vs-select-item
                                :key="index"
                                :value="study.id"
                                :text="study.title"
                                v-for="(study, index) in studyLevels"
                                class="w-full"
                            />
                        </vs-select>
                    </div>

                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <vs-select
                            v-model="form.country_id"
                            class="w-full select-large"
                            label="Select Country"
                            placeholder="Select Country"
                            autocomplete
                        >
                            <vs-select-item
                                :key="index"
                                :value="country.id"
                                :text="country.name"
                                v-for="(country, index) in countries"
                                class="w-full"
                            />
                        </vs-select>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/6 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="World Ranking"
                            v-model="form.world_ranking"
                        />
                    </div>
                    <div class="vx-col sm:w-1/3 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="World Ranking Source"
                            v-model="form.world_ranking_source"
                        />
                    </div>
                    <div class="vx-col sm:w-1/6 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="National Ranking"
                            v-model="form.national_rank"
                        />
                    </div>
                    <div class="vx-col sm:w-1/3 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="National Ranking Source"
                            v-model="form.national_ranking_source"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="IELTS Score"
                            v-model="form.ielts_score"
                        />
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <vs-input
                            class="w-full"
                            label="Subject"
                            v-model="form.subject"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div
                        class="vx-col sm:w-1/2 w-full mt-4"
                        v-if="form.country_id == 3"
                    >
                        <vs-input
                            type="text"
                            class="w-full"
                            label="Cricos Code"
                            v-model="form.cricos_code"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <div class="mt-2 mb-base">
                            <label class="text-sm"
                                >Is Scholarship Available?</label
                            >
                            <div class="mt-2">
                                <vs-radio
                                    v-model="form.is_scholarship_available"
                                    vs-value="scholarship_1"
                                    class="mr-4"
                                    >Yes</vs-radio
                                >
                                <vs-radio
                                    v-model="form.is_scholarship_available"
                                    vs-value="scholarship_0"
                                    class="mr-4"
                                    >No</vs-radio
                                >
                            </div>
                        </div>
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <div class="mt-2 mb-base">
                            <label class="text-sm"
                                >Is Internship Available?</label
                            >
                            <div class="mt-2">
                                <vs-radio
                                    v-model="form.is_internship_available"
                                    vs-value="internship_1"
                                    class="mr-4"
                                    >Yes</vs-radio
                                >
                                <vs-radio
                                    v-model="form.is_internship_available"
                                    vs-value="internship_0"
                                    class="mr-4"
                                    >No</vs-radio
                                >
                            </div>
                        </div>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <template v-if="form.image">
                            <div class="img-container w-64 ">
                                <img
                                    :src="form.image"
                                    alt="img"
                                    class="responsive rounded"
                                />
                            </div>

                            <div class="modify-img flex mt-5">
                                <input
                                    type="file"
                                    class="hidden"
                                    ref="updateImgInput"
                                    @change="updateCurrImg"
                                    accept="image/*"
                                />
                                <vs-button
                                    class="danger mt-3 mb-4"
                                    size="small"
                                    @click="removeImage()"
                                    >Remove Image</vs-button
                                >
                            </div>
                        </template>
                        <label class="text-sm">Upload University Logo</label>
                        <div class="upload-img mt-5">
                            <input
                                type="file"
                                class="hidden"
                                ref="uploadImgInput"
                                @change="updateCurrImg"
                                accept="image/*"
                            />
                            <vs-button @click="$refs.uploadImgInput.click()"
                                >Upload Image</vs-button
                            >
                        </div>
                    </div>
                </div>
                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full">
                        <label class="text-sm">English Requirements</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.english_requirements"
                        ></editor>
                    </div>
                </div>
                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full">
                        <label class="text-sm">Next Intake Details</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.next_intake_details"
                        ></editor>
                    </div>
                </div>

                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full ">
                        <label class="text-sm">About Course</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.course_for_you"
                        ></editor>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col w-full">
                        <vs-button
                            class="float-right button-with-loading"
                            @click.prevent="saveCourse()"
                            >Update Course</vs-button
                        >
                    </div>
                </div>
            </form>
        </ValidationObserver>
    </vx-card>
</template>

<script>
require("../../../vendor/tinymce.min.js");
import { AgGridVue } from "ag-grid-vue";
import flatPickr from "vue-flatpickr-component";
import Editor from "@tinymce/tinymce-vue";
import "flatpickr/dist/flatpickr.css";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";

export default {
    components: {
        AgGridVue,
        Editor,
        flatPickr
    },
    data() {
        return {
            editorConfig: {
                height: 300,
                menubar: true,
                plugins: [
                    "print preview powerpaste paste casechange searchreplace autolink autosave save directionality tinycomments mentions quickbars linkchecker emoticons advtable",
                    "advcode visualblocks visualchars fullscreen image link media mediaembed textpattern noneditable help formatpainter permanentpen",
                    "table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists checklist wordcount tinymcespellchecker a11ychecker imagetools pageembed charmap"
                ],
                toolbar:
                    "undo redo | formatselect | bold italic backcolor | \
                alignleft aligncenter alignright alignjustify | \
                bullist numlist outdent indent | removeformat | help"
            },
            configFromdateTimePicker: {
                dateFormat: "Y-m-d"
            },
            new_image: null,
            form: {
                image: null,
                title: null,
                study_level_id: null,
                subject: null,
                country_id: null,
                university_id: null,
                category_id: null,
                subcategory_id: null,
                national_rank: null,
                start_date: null,
                qualification: null,
                english_requirements: null,
                next_intake_details: null,
                world_ranking: null,
                national_ranking_source: null,
                world_ranking_source: null,
                ielts_score: null,
                cricos_code: null,
                is_scholarship_available: null,
                is_internship_available: null,
                course_for_you: null
            },
            categories: [],
            courses: [],
            studyLevels: [],
            countries: [],
            subcategories: [],
            universities: []
        };
    },
    created() {
        this.getData();
    },
    methods: {
        updateCurrImg(input) {
            if (input.target.files && input.target.files[0]) {
                var reader = new FileReader();
                reader.onload = e => {
                    this.form.image = e.target.result;
                    this.new_image = input.target.files[0];
                };
                reader.readAsDataURL(input.target.files[0]);
            }
        },
        onFromChange(selectedDates, dateStr, instance) {
            this.$set(this.configTodateTimePicker, "minDate", dateStr);
        },
        getData() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.edit", [this.$route.params.id]))
                .then(response => {
                    this.form = response.data.course;
                    this.studyLevels = response.data.study_levels;
                    this.countries = response.data.countries;
                    this.categories = response.data.categories;
                    this.universities = response.data.universities;
                    this.form.is_internship_available =
                        response.data.course.is_internship_available == 1
                            ? "internship_1"
                            : "internship_0";
                    this.form.is_scholarship_available =
                        response.data.course.is_scholarship_available == 1
                            ? "scholarship_1"
                            : "scholarship_0";
                    if (response.data.course.image !== null) {
                        this.form.image =
                            "/uploads/courses/" + response.data.course.image;
                    }

                    this.$vs.loading.close();
                });
        },
        getSubCategories(category_id) {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.subcategories"), {
                    params: {
                        id: category_id
                    }
                })
                .then(response => {
                    this.subcategories = response.data;
                    this.$vs.loading.close();
                });
        },
        saveCourse() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                let rawData = JSON.stringify(this.form);
                let formData = new FormData();
                if (
                    typeof this.new_image !== "undefined" &&
                    this.new_image !== null
                ) {
                    formData.append(
                        "image",
                        this.new_image,
                        this.new_image.name
                    );
                }
                formData.append("data", rawData);
                formData.append("_method", "PATCH");
                axios
                    .post(
                        route("admin.courses.update", [this.$route.params.id]),
                        formData
                    )
                    .then(response => {
                        if (response.data.status === true) {
                            // this.form.image = response.data.image;
                            this.ToasterSuccess(response.data.message);
                            this.$vs.loading.close(
                                ".button-with-loading > .con-vs-loading"
                            );
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch(err => {
                        this.ToasterFailed(err.response.data.message);
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    });
            });
        },
        removeImage() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.image.delete"), {
                    params: {
                        id: this.$route.params.id
                    }
                })
                .then(response => {
                    if (response.data.status === true) {
                        this.form.image = null;
                        this.ToasterSuccess(response.data.message);
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch(err => {
                    this.$vs.loading.close();
                });
        },
        resetForm() {
            var self = this;
            Object.keys(this.form).forEach(function(key, index) {
                self.form[key] = "";
            });
        },
        ToasterSuccess(message) {
            this.$vs.notify({
                title: "Success",
                text: message,
                color: "success",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-check-circle"
            });
        },
        ToasterFailed(message) {
            this.$vs.notify({
                title: "Failed",
                text: message,
                color: "danger",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-alert-circle"
            });
        }
    }
};
</script>
