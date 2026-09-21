<template>
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#!"><i class="feather icon-home"></i></a></li>
                <li class="breadcrumb-item"><a :href="site_path+'/'">Home</a></li>
                <li class="breadcrumb-item"><a :href="site_path+'/report'">Report</a></li>
                <li class="breadcrumb-item active" aria-current="page">User Activity Logs</li>
            </ol>
        </nav>
        <!-- Page Heading -->
     

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Search By</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-4 col-lg-3">
                        <label for="from_date">From Date</label>
                        <input type="text" class="form-control datetimepicker" id="from_date" name="from_date"
                        v-model="search.from_date">
                    </div>
                    <div class="form-group col-md-4 col-lg-3">
                        <label for="to_date">To Date</label>
                        <input type="text" class="form-control datetimepicker" id="to_date" name="to_date"
                        v-model="search.to_date">
                    </div>

                    <div class="form-group col-md-4 col-lg-3">
                        <label >User</label>
                        <select id="user_id" class="form-control"
                                 v-model="search.user_id" style="width:100%">
                            <option value="">Select One</option>
                            <option v-for="u in users" :value="u.id"  >{{u.name}}</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4 col-lg-3">
                        <label>Action</label>
                        <select id="user_action" class="form-control"
                                v-model="search.user_action" style="width:100%">
                            <option value="">Select One</option>
                            <option value='created'>Created</option>
                            <option value='updated'>Updated</option>
                            <option value='deleted'>Deleted</option>
                            <option value='status_changed'>Changed Status</option>
                        </select>
                    </div>
                  
                    <div class="form-group col-md-4 col-lg-3">
                        <label for="main_module">Main Module</label>
                        <select id="main_module" class="form-control mm-txt"
                                name="main_module" v-model="search.main_module" style="width:100%" required
                        >
                            <option value="">Select One</option>
                            <option v-for="m,k in modules" :value="k">{{k}}</option>
                        </select>
                    </div>
                     <div class="form-group col-md-4 col-lg-3">
                        <label >Sub-Module</label>
                        <select id="sub_module" class="form-control"
                                 v-model="search.sub_module" style="width:100%">
                            <option value="">Select One</option>
                            <option v-for="sm in sub_modules" :value="sm.key" >{{sm.label}}</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3 col-lg-2">
                        <label class="small" for="search">&nbsp;</label>
                        <button
                          class="form-control btn btn-primary font-weight-bold"
                          @click="getData(1)"
                        ><i class="fas fa-search"></i> &nbsp;&nbsp;Search </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- table start -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Activity Logs</h6>
            </div>
            <div class="card-body">
            <!--<div class="text-right mb-2" v-if="data.length>0" >
                <button class="btn btn-primary btn-icon btn-sm" @click="exportExcel()"><i class="fas fa-print"></i> &nbsp;Export Excel</button>
            </div>-->
              <div class="table-responsive horizontal-scroll" v-if="data.length > 0">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th class="text-center">User Name</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Description</th>
                                    <th></th>
                                </tr>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th class="text-center">No.</th>
                                <th class="text-center">User Name</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Description</th>
                                <th></th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <tr v-for="d,index in data">
                                <td class="text-right">{{((currentPage * perPage) - perPage) + (index+1)}}</td>
                                <td class="textalign">{{d.user_name}}</td>
                                <td class="textalign">{{dateFormat(d.created_at)}}</td>
                                <td class="textalign">{{d.action}}</td>
                                <td >{{d.description}}</td>
                                <th>
                                    <!--<button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#detailModal">-->
                                    <button  class="btn btn-sm btn-primary" style="" 
                                        type="button" @click="showDetails(d.id)">
                                      Details
                                    </button>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else>
                    <h5 class="text-center m-5">No record found!</h5>
                </div>

            </div>

            <div class="card-footer text-center">
          
              <!-- pagination start -->
              <div class="row" style="overflow:auto">
                <div class="col-12">
                  <template v-if="data.length > 0">
                    <div class="overflow-auto text-center" style="display:inline-block">
                      <!-- Use text in props -->
                      <b-pagination
                        v-model="currentPage"
                        :total-rows="rows"
                        :per-page="perPage"
                        first-text="First"
                        prev-text="Prev"
                        next-text="Next"
                        last-text="Last"
                      >
                        <template v-slot:first-text><span class="text-success" v-on:click="getData(1)">First</span></template>
                        <template v-slot:prev-text><span class="text-danger" v-on:click="getData(currentPage)">Prev</span></template>
                        <template v-slot:next-text><span class="text-warning" v-on:click="getData(currentPage)">Next</span></template>
                        <template v-slot:last-text><span class="text-info" v-on:click="getData(pagination.last_page)">Last</span></template>
                        <template v-slot:ellipsis-text>
                        </template>
                        <template v-slot:page="{ page, active }">
                          <span v-if="active"><b>{{ page }}</b></span>
                          <span v-else v-on:click="getData(page)">{{ page }}</span>
                        </template>
                      </b-pagination>
                    </div>
                  </template>
                </div>
              </div>
              <!-- pagination end -->
            </div>
        </div>
        <!-- table end -->
        <div id="loading" class="text-center"><img :src="storage_path+'/image/loader_2.gif'" /></div>


        <!-- detail Modal -->
        <div class="modal fade activity_modal" id="detailModal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal modal-dialog-centered" role="document">
            <div class="modal-content">
              
              <div class="modal-header py-2">
                <h6 class="">{{activity.description}}</h6>
                <button type="button" class="close" data-dismiss="modal">
                  <span>&times;</span>
                </button>
              </div>

              <div class="modal-body activity_modal_body">
                    <div v-html="activity.detail"></div>
              </div>

            </div>
          </div>
        </div>
        <!-- detail Modal -->

    </div>

</template>
<script>
    export default {

        data() {
            return {
                search: {
                    from_date: "",
                    to_date: "", 
                    user_id:'',
                    user_action:'',
                    main_module:'',
                    sub_module:'',
                },
                pagination: {
                    total: "",
                    next: "",
                    prev: "",
                    last_page: "",
                    current_page: "",
                    next_page_url:""
                },
                activity: {
                    description: "",
                    detail: ""
                },
                rows: "",
                perPage: "30",
                currentPage: 1,
                data: [],
                user_role: '',
                user_year: "",
                site_path: '',
                storage_path: '',
                users: [],
                modules: {
                        Sale: [
                            { key: 'Order', label: 'Sale Order' },
                            { key: 'Sale', label: 'Sale Invoice'},
                            { key: 'Collection', label: 'Credit Collection'},
                            { key: 'CreditNote', label: 'Credit Note'},
                            { key: 'SaleDelivery', label: 'Delivery'}
                        ],

                        Purchase: [
                            { key: 'PurchaseInvoice', label: 'Purchase Invoice'},
                            { key: 'PurchaseCollection', label: 'Credit Payment'},
                            { key: 'PurchaseCreditNote', label: 'Debit Note'}
                        ],

                        Inventory: [
                            { key: 'MainWarehouseEntry', label: 'Main Warehouse Entry'},
                            { key: 'Transfer', label: 'Internal Transfer'},
                            { key: 'Transfer', label: 'Internal Receive'},
                            { key: 'InventoryAdjustment', label: 'Inventory Adjustment'}
                        ],

                        Account: [
                            { key: 'AccountHead', label: 'Account Head'},
                            { key: 'SubAccount', label: 'Sub Account'},
                            { key: 'Receipt', label: 'Receipt'},
                            { key: 'Payment', label: 'Payment'},
                            { key: 'CashTransfer', label: 'Cash Transfer'},
                            { key: 'JournalEntry', label: 'Journal Entry'}
                        ],
                    },

                sub_modules: [],
            };
        },

        created() {
            this.user_year = document.querySelector("meta[name='user-year-likelink']").getAttribute('content');
            this.user_role = document.querySelector("meta[name='user-role']").getAttribute('content');

            this.site_path = document.querySelector("meta[name='site-path']").getAttribute('content');
            //this.site_path = this.site_path.substring(this.site_path.lastIndexOf('/')+1);
            this.storage_path = document.querySelector("meta[name='storage-path']").getAttribute('content');

            this.user_role_id = document.querySelector("meta[name='user-role-id']").getAttribute('content');
            
            if(this.user_role != "system")
            {
                var url =  window.location.origin;
                window.location.replace(url);
            }
  
        },

        mounted() {
            $('#loading').hide();
             
            let app = this;
            app.initUsers();
            $("#from_date")
                .datetimepicker({
            icons: {
                    time: "fa fa-clock-o",
                    date: "fa fa-calendar",
                    up: "fa fa-chevron-up",
                    down: "fa fa-chevron-down",
                    previous: "fa fa-chevron-left",
                    next: "fa fa-chevron-right",
                    today: "fa fa-screenshot",
                    clear: "fa fa-trash",
                    close: "fa fa-remove"
                },
                format:"YYYY-MM-DD",
               // minDate: app.user_year+"-01-01",
               // maxDate: app.user_year+"-12-31",
            })
            .on("dp.show", function(e) {
                var y = new Date().getFullYear();
                if(app.user_year < y) { 
                  if(app.search.from_date == app.user_year+"-12-31" || app.search.from_date == '') {
                    app.search.from_date = app.user_year+"-12-31";
                  }
                }
            })
            .on("dp.change", function(e) {
                app.search.month='';
                $('#month_id').val('').trigger('change');
                app.search.year='';
                $('#year_id').val('').trigger('change');
                var formatedValue = e.date.format("YYYY-MM-DD");
                //console.log(formatedValue);
                app.search.from_date = formatedValue;
            });

            $("#to_date")
                .datetimepicker({
            icons: {
                    time: "fa fa-clock-o",
                    date: "fa fa-calendar",
                    up: "fa fa-chevron-up",
                    down: "fa fa-chevron-down",
                    previous: "fa fa-chevron-left",
                    next: "fa fa-chevron-right",
                    today: "fa fa-screenshot",
                    clear: "fa fa-trash",
                    close: "fa fa-remove"
                },
                format:"YYYY-MM-DD",
               // minDate: app.user_year+"-01-01",
               // maxDate: app.user_year+"-12-31",
            })
            .on("dp.show", function(e) {
                var y = new Date().getFullYear();
                if(app.user_year < y) { 
                  if(app.search.to_date == app.user_year+"-12-31" || app.search.to_date == '') {
                    app.search.to_date = app.user_year+"-12-31";
                  }
                }
            })
            .on("dp.change", function(e) {
                app.search.month='';
                $('#month_id').val('').trigger('change');
                app.search.yeaer='';
                $('#year_id').val('').trigger('change');
                var formatedValue = e.date.format("YYYY-MM-DD");
                //console.log(formatedValue);
                app.search.to_date = formatedValue;
            });

            $('#user_id').select2();
            $('#user_id').on('select2:select',function(e){
                var data = e.params.data;
                app.search.user_id=data.id;
            });

            $('#user_action').select2();
            $('#user_action').on('select2:select',function(e){
                var data = e.params.data;
                app.search.user_action=data.id;
            });

            $('#main_module').select2();
            $('#main_module').on('select2:select',function(e){
                var data = e.params.data;
                app.search.main_module = data.id;
                app.sub_modules = app.modules[data.id];
                $('#sub_module').select2();

            });

            $('#sub_module').select2();
            $('#sub_module').on('select2:select',function(e){
                var data = e.params.data;
                app.search.sub_module=data.id;
            });

        },

        methods: {

            initMonth(){
                var month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                // var month=['0'=>'Jan','1'=>'Feb'];
                this.month=month;
            },
            initYear(){
                var year = [];
                for(var $y=2020; $y<=this.user_year; $y++) {
                    year.push($y);
                }
                //var year=['2020','2021'];
                this.year=year;
            },

            initUsers() {
              axios.get("/users/all").then(({ data }) => (this.users = data.data));
              $("#user_id").select2();
            },


            showDetails(id) {

                let app = this;
                $("#loading").show();

                /*$('#detailModal').modal('show');
                app.activity.description = 'description';
                app.activity.detail = id;*/

                axios.get("/activity_log/detail/"+id).then(function(response) {
                    $("#loading").hide();
                    $('#detailModal').modal('show');
                    let data = response.data;
                    app.activity.description = data.description;
                    app.activity.detail = data.detail;
                }); 
            },

            getData(page = 1) {

                if(this.search.main_module != "" && this.search.sub_module == "") { 
                    swal("Warning!", "Sub-Module is required!", "warning");
                    return false;
                } else {
                $("#loading").show();
                let app = this;
                var search =
                    "&from_date=" +
                    app.search.from_date +
                    "&to_date=" +
                    app.search.to_date +
                     "&user_id=" +
                    app.search.user_id +
                    "&user_action=" +
                    app.search.user_action +
                    "&main_module=" +
                    app.search.main_module +
                    "&sub_module=" +
                    app.search.sub_module;
                    axios.get("/report/user_activity_logs?page=" + page + search).then(function(response) {
                        $("#loading").hide();
                        let data = response.data.data;
                        app.data = data.data;
                        app.pagination.last_page = data.last_page;
                        app.pagination.next = data.next_page_url;
                        app.pagination.prev = data.prev_page_url;
                        app.pagination.total = data.total;
                        app.pagination.current_page = data.current_page;
                        app.pagination.next_page_url = data.next_page_url;


                        app.rows = data.total;
                        app.currentPage = data.current_page;
                    }); 
                }
            },
            /*exportExcel() { 
                let app = this;   
                 var search =
                "&from_date=" +
                app.search.from_date +
                "&to_date=" +
                app.search.to_date +
                 "&product_code=" +
                app.search.product_code +
                "&product_name=" +
                app.search.product_name;
                var baseurl = window.location.origin;
                window.open(this.site_path+'/report/cogs_export?'+search);
            },*/
            dateFormat(d) {
                //return moment(d).format('YYYY-MM-DD');
                return moment(d).format('DD-MM-YYYY');
            },
            numberWithCommas(x) {
                if(x != null) {
                  return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                } else {
                  return x;
                }
            },

            dateFormat(d) {
                return moment(d).format('YYYY-MM-DD');
            },

            localTime(utcTime) 
            {
                var utcDate = moment.utc(utcTime+'Z');
                // Apply a time zone
                var localTimezone = utcDate.tz('Asia/Rangoon');
                return localTimezone.format('YYYY-MM-DD HH:mm:ss');
            },

        },

        
    }
</script>