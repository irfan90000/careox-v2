<template>
    <div>
        <admin-layout>
            <section class="invoice-view-wrapper">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-12 mt-1">
                            <h5>Customer# {{customer.id}} </h5>
                        <div class="row">
                            <div  class="col-xl-12 col-md-12 col-12 mt-1">
                                <div class="card invoice-print-area mb-0">
                                    <div class="card-body mx-25 pb-1">
                                        <div class="row invoice-info pr-0 mr-0">
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                                                <div class="mb-0 title-col ">
                                                    <p class="padding-change">Name</p>
                                                </div>
                                                <div class="mb-0 title-col ">
                                                    <p class="padding-change">Email</p>
                                                </div>
                                                <div class="mb-0 title-col ">
                                                    <p class="padding-change">Phone</p>
                                                </div>
                                                <div class="mb-0">
                                                    <p class="padding-change">Address</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-md-6 col-6">
                                                <div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                                customer.name
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                                customer.email
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                                customer.phone
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">
                                                            {{customer.address1_2}},{{customer.house_number}} , {{customer.city}} , {{customer.postcode}} , {{customer.country}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                             <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                                                <p class="padding-change">Channel</p>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-md-6 col-6">
                                                <div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{customer.channel.name}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </admin-layout>
    </div>
</template>

<script>
import moment from 'moment';
import Button from "../../Jetstream/Button"
import EmailForm from "@/components/EmailForm";
import Pagination from "../../admin/Pagination";
import Multiselect123 from '@vueform/multiselect'
import AdminLayout from "../../Layouts/AdminLayout";
import ErrorComponent from '../../components/ErrorComponent'
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

export default {

    name: "Show",
    props: ['customer'],

    components: {
        EmailForm,
        Button,
        AdminLayout,
        Pagination,
        ConfirmatiomModal,
        ErrorComponent,
        Multiselect123
    },

    data() {
        return {
            query: {
                query: '',
                id: false,
                name: false,
                enable: false,
                disable: false,
                updated: false,
                direction: null,
            },
            ErrorComponent: false,
            spare_part: false,
            sweetAlert: false,
            sourceField: false,
            itemId: '',
            notesId: '',
            options: [],
            errors: [],
            sparepart_item: []
        }
    },

    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Customers Details";
    },
    mounted() {
        if (this.params) {
            Object.assign(this.query, this.params);
        }
    },
    methods: {
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY hh:mm')
        },
        addCaseTypes() {
            this.errors = [];
            this.updated = false
            this.form2 = this.$inertia.form({
                case_type: '',
                value: [],
                description: '',
            });
        },
        otherType: function () {
            if (this.form2.case_type == 'spareparts') {
                this.form2.case_type = this.form2.case_type;
                this.spare_part = true;
            } else {
                this.spare_part = false;
            }
        },
        chennalEmail() {
            this.$inertia.visit(route('fetch-email.create'), {
                method: 'get',
                data: {
                }
            })
        },
    }
}
</script>
<style src="@vueform/multiselect/themes/default.css"></style>

<style scoped>
.t-header {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

.action {
    padding-top: 8px !important;
    padding-bottom: 8px !important;
}

.text-small {
    font-size: 14px !important;
}

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
    height: auto !important;
    width: 100%;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.error {
    color: red !important;
    font-weight: lighter;
    margin-bottom: 10px;
}

.img {
    height: 100px;
    display: block;
    margin-left: auto;
    margin-right: auto;
}

.text-title-icon {
    vertical-align: super;
}

.back {
    background-color: red !important;
    color: #FFFFFF !important;
}

.custom-collapse {
    margin-bottom: -14px;
    margin-top: 9px;
}

.document-card {
    padding-bottom: 5px;
}

.document-add {
    padding-top: 10px;
    padding-bottom: 5px;
}

.email-card {
    padding-top: 26px;
    padding-bottom: 15px;
}
</style>
