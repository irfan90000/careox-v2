<template>
    <div>
        <admin-layout>
            <section class="invoice-view-wrapper">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-12 mt-1">
                        <div class="col-12 px-0">
                            <h6 class="card-title mb-0 pt-0"></h6>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-md-12 col-12 mt-1" v-if="order">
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
                                                    <p class="padding-change">Shipping Address</p>
                                                </div>
                                                <div class="mb-0">
                                                    <p class="padding-change"
                                                       v-if="order.billing_address_1_2">Billing
                                                        Address</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-md-6 col-6">
                                                <div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                            order.customer.name
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                            order.customer.email
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                            order.customer.phone
                                                            }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">
                                                            {{ order.shipping_address_1 }}</p>
                                                    </div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">
                                                            {{ order.billing_address_1_2 }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                                                <p class="padding-change">Order#</p>
                                                <div class="mb-0">
                                                    <p class="padding-change">Product Name</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-sm-6 col-md-6 col-6">
                                                <div>
                                                    <div class="mb-0">
                                                        <p class="padding-change">{{
                                                            order.order_number
                                                            }}</p>
                                                    </div>
                                                    <!-- <div class="mb-0">
                                                        <p class="padding-change" v-for="caseItem in cases.case_item">{{
                                                            caseItem.product ? caseItem.product.name : 'P1 T600'
                                                            }}</p>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-md-12 col-12 mt-1" v-else>
                                <p>No Order Exist</p>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-12 pt-1 pl-1 d-flex justify-content-between" v-if="cases.emails.length>0">
                        <h6 class="card-title mb-0 pt-1">Emails</h6>
                        <span @click="chennalEmail" class="btn btn-primary" data-repeater-create="">
                      Fetch Emails
                 </span>
                    </div> -->
                   
                    <div class="col-12 pt-1 pl-1">
                        <h6 class="card-title mb-0 pt-0">Case Details</h6>
                    </div>
                    <div class="col-xl-12 col-md-12 col-12 mt-1">
                        <div>
                            <form class="form" @submit.prevent="submit">
                                <div class="row px-1">
                                    <div class="card py-o">
                                        <div class="card-body py-0">
                                            <div class="row">
                                                <div class="col-12 px-0">
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0">
                                                            <label>Source*</label>
                                                            <select class="form-select" id="source"
                                                                    @change="otherSource"
                                                                    name="source"
                                                                    v-model="form.source">
                                                                <option value="" disabled>Select Source</option>
                                                                <option v-for="source in sources"
                                                                        :value="source.value">
                                                                    {{ source.value }}
                                                                </option>
                                                                <ErrorComponent
                                                                    input="case_types"></ErrorComponent>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0" v-if="sourceField">
                                                            <label for="order-number">Other's</label>
                                                            <input type="text" v-model="form.source_other"
                                                                   id="source_other"
                                                                   class="form-control"
                                                                   name="source_other">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0">
                                                            <label>Priority*</label>
                                                            <select id="priority" name="priority"
                                                                    v-model="form.priority"
                                                                    class="form-select">
                                                                <option value="" disabled>Select Priority</option>
                                                                <option v-for="prioritys in priorities"
                                                                        :value="prioritys.value">
                                                                    {{ prioritys.value }}
                                                                </option>
                                                                <ErrorComponent
                                                                    input="priority"></ErrorComponent>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0">
                                                            <label>Case type*</label>
                                                            <select class="form-select" id="type"
                                                                    @change="otherType"
                                                                    name="type"
                                                                    v-model="form.type">
                                                                <option value="" disabled>Select Case Type</option>
                                                                <option v-for="case_type in case_types"
                                                                        :value="case_type.value">
                                                                    {{ case_type.value }}
                                                                </option>
                                                                <ErrorComponent
                                                                    input="case_types"></ErrorComponent>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0" v-if="typeField">
                                                            <label for="order-number">Other's</label>
                                                            <input type="text" v-model="form.type_other"
                                                                   id="typeField"
                                                                   class="form-control"
                                                                   name="type_other">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0">
                                                            <label>Customer Note</label>
                                                            <textarea class="form-control no-resize"
                                                                      v-model="form.description"
                                                                      rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-8 col-sm-8 col-12">
                                                        <div class="form-group pt-1 my-0">
                                                            <label>Order status</label>
                                                            <select class="form-select" id="case_status"
                                                                    name="case_status"
                                                                    v-model="form.status">
                                                                <option value=""></option>
                                                                <option v-for="status in case_statuses"
                                                                        :value="status.value">
                                                                    {{ status.value }}
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-11 d-flex justify-content-start px-0 pt-1 pl-1">
                                                    <button type="submit" class="btn btn-primary mr-1 mb-1">
                                                        Save
                                                    </button>
                                                    <inertia-link :href="route('cases.create',cases.id)"
                                                                  type="button"
                                                                  class="btn btn-light-secondary mr-1 mb-1">
                                                        Back
                                                    </inertia-link>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card document-card">
                                        <div class="col-12">
                                            <div data-v-3b708b6e="" class="row pb-0.5">
                                                <div class="col-10">
                                                    <h5 class="card-title mb-0 pt-1">
                                                        Documents</h5></div>
                                                <div class="col-2 document-add">
                                                    <a :href="route('cases.document.create',cases.id)"
                                                       class="bx bxs-plus-circle primary float-right add-btn font-large-1">
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card" v-if="cases.documents.length > 0">
                                                <div class="card-content">
                                                    <div class="table-responsive">
                                                        <div>
                                                            <table class="table table-hover mb-0">
                                                                <thead>
                                                                <tr>
                                                                    <th class="text-left pl-1 py-0 my-0 text-truncate t-header">
                                                                        Title
                                                                    </th>
                                                                    <th class="text-center py-0 my-0 text-truncate t-header">
                                                                        File
                                                                    </th>
                                                                    <th class="text-center py-0 my-0 text-truncate t-header">
                                                                        Description
                                                                    </th>
                                                                    <th class="text-right r py-0 my-0 text-truncate t-header"></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr v-for="document in cases.documents"
                                                                    class="py-0 my-0">
                                                                    <td class="text-left cursor-pointer px-1 py-0 my-0 text-truncate">
                                                                        <div v-if="document.file_type === 'pdf'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-pdf danger font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'csv'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file success font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'docx'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-doc primary font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'txt'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-txt font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'jpg'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-jpg font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'png'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-png font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'TXT'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-txt font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>

                                                                        <div
                                                                            v-else-if="document.file_type === 'PDF'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-pdf danger font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'CSV'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file success font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'DOCX'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-doc primary font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'JPG'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-jpg font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div
                                                                            v-else-if="document.file_type === 'PNG'">
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-png font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                        <div v-else>
                                                                            <a :href="route('view.cases.document',document.id)">
                                                                                <i class="bx bxs-file-image font-large-1"></i>
                                                                            </a>
                                                                            <span class="text-title-icon pl-0.5">{{
                                                                                    document.title
                                                                                }}</span>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-center small cursor-pointer py-0 my-0 text-truncate">
                                                                        {{ document.file.substring(18) }}
                                                                    </td>
                                                                    <td class="text-center small cursor-pointer py-0 my-0 text-truncate">
                                                                        {{ document.description }}
                                                                    </td>
                                                                    <td class="text-right text-small action pr-1">
                                                                        <a :href="route('export.cases.document', document.id)">
                                                                                    <span
                                                                                        class="badge-circle badge-circle-light-secondary action">
                                                                                        <i class="bx bx-download font-medium-1 align-items-center text-center"></i>
                                                                                    </span>
                                                                        </a>
                                                                        <inertia-link
                                                                            :href="route('cases.document.edit', document.id)">
                                                                                    <span
                                                                                        class="badge-circle badge-circle-light-secondary  action">
                                                                                        <i class="bx bx-edit font-medium-1 align-items-center text-left"></i>
                                                                                    </span>
                                                                        </inertia-link>
                                                                        <button
                                                                            v-on:click="confirmDelete(document.id)">
                                                                            <span
                                                                                class="badge-circle badge-circle-light-secondary ml-1/6">
                                                                                <i class="bx bx-trash font-medium-1 text-left"></i>
                                                                            </span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card document-card">
                                        <div class="col-12">
                                            <div data-v-3b708b6e="" class="row pb-0.5">
                                                <div class="col-10">
                                                    <h5 class="card-title mb-0 pt-1">Notes</h5>
                                                </div>
                                                <div class="col-2 document-add">
                                                    <div class="col form-group pr-0 pb-1">
                                                        <a :href="route('cases.notes.create',cases.id)"
                                                           class="bx bxs-plus-circle primary float-right add-btn font-large-1">
                                                        </a>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="card" v-if="cases.notes.length > 0">
                                                <div class="card-content">
                                                    <div class="table-responsive">
                                                        <div>
                                                            <table class="table table-hover mb-0">
                                                                <thead>
                                                                <tr>
                                                                    <th class="text-left pl-1 py-0 my-0 text-truncate t-header">
                                                                        User
                                                                    </th>
                                                                    <th class="text-center py-0 my-0 text-truncate t-header">
                                                                        Date
                                                                    </th>
                                                                    <th class="text-center py-0 my-0 text-truncate t-header">
                                                                        Comments
                                                                    </th>
                                                                    <th class="text-right r py-0 my-0 text-truncate t-header"></th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr v-for="note in cases.notes"
                                                                    class="py-0 my-0">
                                                                    <td class="text-left cursor-pointer px-1 py-0 my-0 text-truncate">
                                                                        {{ note.user?note.user.name: '' }}
                                                                    </td>
                                                                    <td class="text-center small cursor-pointer py-0 my-0 text-truncate">
                                                                        {{ formatDate(note.date) }}
                                                                    </td>
                                                                    <td class="text-center small cursor-pointer py-0 my-0 text-truncate">
                                                                        {{ note.comment }}
                                                                    </td>
                                                                    <td class="text-right text-small action pr-1">
                                                                        <inertia-link
                                                                            :href="route('cases.notes.edit', note.id)">
                                                                                <span
                                                                                    class="badge-circle badge-circle-light-secondary  action">
                                                                                    <i class="bx bx-edit font-medium-1 align-items-center text-left"></i>
                                                                                </span>
                                                                        </inertia-link>
                                                                        <button
                                                                            v-on:click="confirmNotesDelete(note.id)">
                                                                                <span
                                                                                    class="badge-circle badge-circle-light-secondary ml-1/6">
                                                                                    <i class="bx bx-trash font-medium-1 text-left"></i>
                                                                                </span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem">
            </ConfirmatiomModal>
        </admin-layout>
    </div>
</template>

<script>

    import Button from "../../Jetstream/Button"
    import Pagination from "../../admin/Pagination";
    import EmailForm from "@/components/EmailForm";
    import AdminLayout from "../../Layouts/AdminLayout";
    import ErrorComponent from '../../components/ErrorComponent'
    import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

    export default {

        name: "Show",
        props: ['order', 'sources', 'priorities', 'case_types', 'case_statuses', 'typeField'],

        components: {
            EmailForm,
            Button,
            AdminLayout,
            Pagination,
            ConfirmatiomModal,
            ErrorComponent
        },

        data() {
            return {
                query: {
                    query: '',
                    id: false,
                    name: false,
                    enable: false,
                    disable: false,
                    direction: null,
                },
                ErrorComponent: false,
                sweetAlert: false,
                sourceField: false,
                typeField: false,
                itemId: '',
                notesId: '',
            }
        },

        beforeMount() {
            document.title = process.env.MIX_APP_NAME + " - Show Details";
            console.log(this.order, 'faraz');
            if (this.cases) {
                this.update = true;
                let data = this.cases;
                Object.assign(data, {
                    '_method': 'PUT',
                })
                this.form = this.$inertia.form(data);
            }
        },

        mounted() {
            if (this.params) {
                Object.assign(this.query, this.params);
            }
        },

        methods: {
            submit() {
                this.form.id = this.cases.id ? this.cases.id : '',
                    this.form.post(route('cases.update', this.cases.id))
            },

            changeStatus(e) {
                let target = e.target;
                $('.collapse-header').on('shown.bs.collapse', function () {
                    if (!$(target).hasClass('.card-header')) {
                        $(target).closest('.card-header').addClass('back');
                    } else {
                        $(target).addClass('back');
                    }

                    target = null;
                });
                $('.collapse-header').on('hidden.bs.collapse', function () {
                    // console.log("Closed")
                    // $(target).removeClass('back');
                    if (!$(target).hasClass('.card-header')) {
                        $(target).closest('.card-header').removeClass('back');
                    } else {
                        $(target).removeClass('back');
                    }
                    target = null;
                });
            },

            chennalEmail() {
                this.$inertia.visit(route('fetch-email.create'), {
                    method: 'get',
                    data: {
                        email: this.cases.emails[0].from_email,
                        case_id: this.cases.id
                    }
                })
            },

            otherSource: function () {
                console.log(this.form.source);
                if (this.form.source == 'Others') {
                    this.form.source = this.form.source;
                    this.sourceField = true;
                } else {
                    this.sourceField = false;
                }
            },

            otherType: function () {
                if (this.form.type == 'Others') {
                    this.form.type = this.form.type;
                    this.typeField = true;
                } else {
                    this.typeField = false;
                }
            },

            Clicked() {
                this.sweetAlert = false
            },

            deleteItem() {
                if (this.itemId) {
                    this.sweetAlert = false
                    this.$inertia.delete(`/document/delete/${this.itemId}`)
                }
                if (this.notesId) {
                    this.sweetAlert = false
                    this.$inertia.delete(`/erp/cases/notes/${this.notesId}/delete`)
                }
            },

            confirmDelete(id) {
                this.sweetAlert = true;
                this.itemId = id;
                this.submit = false;
            },

            confirmNotesDelete(id) {
                this.sweetAlert = true;
                this.notesId = id;
                this.submit = false;
            },

            formatDate(date) {
                return moment(date).format('DD/MM/YYYY')
            },
        }
    }
</script>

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
