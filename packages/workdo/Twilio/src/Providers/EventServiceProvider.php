<?php

namespace Workdo\Twilio\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use App\Events\CompanySettingEvent;
use App\Events\CompanySettingMenuEvent;
use Workdo\Twilio\Listeners\CompanyMenuListener;
use Workdo\Twilio\Listeners\CompanySettingListener;
use Workdo\Twilio\Listeners\CompanySettingMenuListener;
use App\Events\CreatePaymentInvoice;
use App\Events\PaymentDestroyInvoice;
use App\Events\SentInvoice;
use App\Events\SentProposal;
use App\Events\StatusChangeProposal;
use Workdo\AamarPay\Events\AamarPaymentStatus;
use Workdo\Benefit\Events\BenefitPaymentStatus;
use Workdo\Cashfree\Events\CashfreePaymentStatus;
use Workdo\Coingate\Events\CoingatePaymentStatus;
use Workdo\Flutterwave\Events\FlutterwavePaymentStatus;
use Workdo\Iyzipay\Events\IyzipayPaymentStatus;
use Workdo\Mercado\Events\MercadoPaymentStatus;
use Workdo\Mollie\Events\MolliePaymentStatus;
use Workdo\Payfast\Events\PayfastPaymentStatus;
use Workdo\Paypal\Events\PaypalPaymentStatus;
use Workdo\Paystack\Events\PaystackPaymentStatus;
use Workdo\PayTab\Events\PaytabPaymentStatus;
use Workdo\Paytm\Events\PaytmPaymentStatus;
use Workdo\PayTR\Events\PaytrPaymentStatus;
use Workdo\Razorpay\Events\RazorpayPaymentStatus;
use Workdo\Retainer\Events\CreatePaymentRetainer;
use Workdo\Skrill\Events\SkrillPaymentStatus;
use Workdo\SSPay\Events\SSpayPaymentStatus;
use Workdo\Stripe\Events\StripePaymentStatus;
use Workdo\Toyyibpay\Events\ToyyibpayPaymentStatus;
use Workdo\Twilio\Listeners\CompanyPaymentLis;
use Workdo\Twilio\Listeners\CreatePaymentInvoiceLis;
use Workdo\Twilio\Listeners\CreatePaymentRetainerLis;
use Workdo\Twilio\Listeners\StatusChangeProposalLis;
use Workdo\YooKassa\Events\YooKassaPaymentStatus;
use Workdo\PaiementPro\Events\PaiementProPaymentStatus;
use Workdo\Fedapay\Events\FedapayPaymentStatus;
use Workdo\PayHere\Events\PayHerePaymentStatus;
use Workdo\Paddle\Events\PaddlePaymentStatus;
use Workdo\Midtrans\Events\MidtransPaymentStatus;
use Workdo\Xendit\Events\XenditPaymentStatus;
use Workdo\Tap\Events\TapPaymentStatus;
use Workdo\Khalti\Events\KhaltiPaymentStatus;
use Workdo\PhonePe\Events\PhonePePaymentStatus;
use Workdo\AuthorizeNet\Events\AuthorizeNetStatus;
use Workdo\CinetPay\Events\CinetPayPaymentStatus;
use Workdo\Nepalste\Events\NepalstePaymentStatus;
use Workdo\SenangPay\Events\SenangPayPaymentStatus;
use Workdo\CyberSource\Events\CybersourceStatus;
use Workdo\Ozow\Events\OzowPaymentStatus;
use Workdo\TwoCheckout\Events\TwoCheckoutPaymentStatus;
use Workdo\Easebuzz\Events\EasebuzzPaymentStatus;
use Workdo\Rotas\Events\AddDayoff;
use Workdo\Appointment\Events\AppointmentStatus;
use Workdo\AgricultureManagement\Events\AssignActivityCultivation;
use App\Events\BankTransferPaymentStatus;
use Workdo\Holidayz\Events\ChangeHotelTheme;
use Workdo\ToDo\Events\CompleteToDo;
use Workdo\Recruitment\Events\ConvertToEmployee;
use Workdo\FixEquipment\Events\CreateAccessories;
use Workdo\School\Events\CreateAdmission;
use Workdo\AgricultureManagement\Events\CreateAgricultureActivities;
use Workdo\AgricultureManagement\Events\CreateAgricultureCrop;
use Workdo\AgricultureManagement\Events\CreateAgricultureCultivation;
use Workdo\AgricultureManagement\Events\CreateAgricultureCycles;
use Workdo\AgricultureManagement\Events\CreateAgricultureOffices;
use Workdo\AgricultureManagement\Events\CreateAgricultureProcess;
use Workdo\AgricultureManagement\Events\CreateAgricultureSeason;
use Workdo\AgricultureManagement\Events\CreateAgricultureServices;
use Workdo\AgricultureManagement\Events\CreateAgriculturefleet;
use Workdo\Hrm\Events\CreateAnnouncement;
use Workdo\VCard\Events\CreateAppointment;
use Workdo\Appointment\Events\CreateAppointments;
use Workdo\Performance\Events\CreateAppraisal;
use Workdo\Internalknowledge\Events\CreateArticle;
use Workdo\Assets\Events\CreateAssetDefective;
use Workdo\Assets\Events\CreateAssetDistribution;
use Workdo\Assets\Events\CreateAssetExtra;
use Workdo\FixEquipment\Events\CreateAsset;
use Workdo\Assets\Events\CreateAssets;
use Workdo\FixEquipment\Events\CreateAudit;
use Workdo\Rotas\Events\CreateAvailability;
use Workdo\Hrm\Events\CreateAward;
use Workdo\Account\Events\CreateBill;
use Workdo\LMS\Events\CreateBlog;
use Workdo\Internalknowledge\Events\CreateBook;
use Workdo\Holidayz\Events\CreateBookingCoupon;
use Workdo\Fleet\Events\CreateBooking;
use Workdo\Taskly\Events\CreateBug;
use Workdo\VCard\Events\CreateBusiness;
use Workdo\CallHub\Events\CallhubTwilioMsg;
use Workdo\InnovationCenter\Events\CreateCategory;
use Workdo\InnovationCenter\Events\CreateChallenge;
use Workdo\ChildcareManagement\Events\CreateChild;
use Workdo\CleaningManagement\Events\CreateCleaningBooking;
use Workdo\CleaningManagement\Events\CreateCleaningInvoice;
use Workdo\CleaningManagement\Events\CreateCleaningTeam;
use Workdo\CMMS\Events\CreateCmmspos;
use Workdo\Commission\Events\CreateCommissionPlan;
use Workdo\Commission\Events\CreateCommissionReceipt;
use Workdo\Hrm\Events\CreateCompanyPolicy;
use Workdo\CMMS\Events\CreateComponent;
use Workdo\ConsignmentManagement\Events\CreateConsignment;
use Workdo\FixEquipment\Events\CreateConsumables;
use Workdo\VCard\Events\CreateContact;
use Workdo\Contract\Events\CreateContract;
use Workdo\LMS\Events\CreateCourse;
use Workdo\LMS\Events\CreateCourseOrder;
use Workdo\InnovationCenter\Events\CreateCreativity;
use Workdo\LMS\Events\CreateCustomPage;
use Workdo\Account\Events\CreateCustomer;
use Workdo\Lead\Events\CreateDeal;
use Workdo\HospitalManagement\Events\CreateDoctor;
use Workdo\Documents\Events\CreateDocuments;
use Workdo\Hrm\Events\CreateEvent;
use Workdo\Goal\Events\CreateFinacialGoal;
use Workdo\FixEquipment\Events\CreateComponent as CreateFixEquipComponent;
use Workdo\Fleet\Events\CreateFleetPayment;
use Workdo\FormBuilder\Events\CreateFormField;
use Workdo\FormBuilder\Events\CreateForm;
use Workdo\Fleet\Events\CreateFuel;
use Workdo\Performance\Events\CreateGoalTracking;
use Workdo\Hrm\Events\CreateHolidays;
use Workdo\HospitalManagement\Events\CreateHospitalAppointment;
use Workdo\HospitalManagement\Events\CreateHospitalMedicine;
use Workdo\Holidayz\Events\CreateHotelCustomer;
use Workdo\Holidayz\Events\CreateHotel;
use Workdo\Holidayz\Events\CreateHotelService;
use Workdo\Performance\Events\CreateIndicator;
use Workdo\ChildcareManagement\Events\CreateInquiry;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionList;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionRequest;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionVehicle;
use Workdo\Fleet\Events\CreateInsurance;
use Workdo\Recruitment\Events\CreateInterviewSchedule;
use App\Events\CreateInvoice;
use Workdo\Recruitment\Events\CreateJobApplication;
use Workdo\Recruitment\Events\CreateJob;
use Workdo\DoubleEntry\Events\CreateJournalAccount;
use Workdo\Lead\Events\CreateLead;
use Workdo\FixEquipment\Events\CreateLicence;
use Workdo\CMMS\Events\CreateLocation;
use Workdo\MachineRepairManagement\Events\CreateMachine;
use Workdo\FixEquipment\Events\CreateMaintenance;
use Workdo\Fleet\Events\CreateMaintenances;
use Workdo\Sales\Events\CreateMeeting;
use Workdo\Taskly\Events\CreateMilestone;
use Workdo\Hrm\Events\CreateMonthlyPayslip;
use Workdo\Newspaper\Events\CreateNewspaperAds;
use Workdo\Newspaper\Events\CreateNewspaperAgent;
use Workdo\Newspaper\Events\CreateNewspaperDistributions;
use Workdo\Newspaper\Events\CreateNewspaperJournalistInfo;
use Workdo\Newspaper\Events\CreateNewspaperJournalist;
use Workdo\Newspaper\Events\CreateNewspaper;
use Workdo\Notes\Events\CreateNotes;
use Workdo\ChildcareManagement\Events\CreateParent;
use Workdo\CMMS\Events\CreatePart;
use Workdo\HospitalManagement\Events\CreatePatient;
use Workdo\Account\Events\CreatePayment;
use Workdo\TourTravelManagement\Events\CreatePersonDetail;
use Workdo\CMMS\Events\CreatePms;
use Workdo\Portfolio\Events\CreatePortfolio;
use Workdo\ConsignmentManagement\Events\CreateProduct;
use Workdo\Taskly\Events\CreateProject;
use Workdo\PropertyManagement\Events\CreatePropertyInvoice;
use Workdo\PropertyManagement\Events\CreateProperty;
use Workdo\PropertyManagement\Events\CreatePropertyUnit;
use App\Events\CreateProposal;
use Workdo\SupportTicket\Events\CreatePublicTicket;
use App\Events\CreatePurchase;
use Workdo\ConsignmentManagement\Events\CreatePurchaseOrder;
use Workdo\Sales\Events\CreateQuote;
use Workdo\Feedback\Events\CreateRating;
use Workdo\LMS\Events\CreateRatting;
use Workdo\MachineRepairManagement\Events\CreateRepairRequest;
use Workdo\Retainer\Events\CreateRetainer;
use Workdo\Account\Events\CreateRevenue;
use Workdo\Holidayz\Events\CreateRoomBooking;
use Workdo\Holidayz\Events\CreateRoomFacility;
use Workdo\Holidayz\Events\CreateRoom;
use Workdo\Rotas\Events\CreateRota;
use Workdo\ConsignmentManagement\Events\CreateSaleOrder;
use Workdo\Sales\Events\CreateSalesInvoice;
use Workdo\Sales\Events\CreateSalesOrder;
use Workdo\School\Events\CreateSchoolEmployee;
use Workdo\School\Events\CreateSchoolHomework;
use Workdo\School\Events\CreateSchoolParent;
use Workdo\School\Events\CreateSchoolStudent;
use Workdo\TourTravelManagement\Events\CreateSeason;
use Workdo\Spreadsheet\Events\CreateSpreadsheet;
use Workdo\School\Events\CreateSubject;
use Workdo\CMMS\Events\CreateSupplier;
use Workdo\Taskly\Events\CreateTaskComment;
use Workdo\Taskly\Events\CreateTask;
use Workdo\Feedback\Events\CreateTemplate;
use Workdo\PropertyManagement\Events\CreateTenant;
use Workdo\SupportTicket\Events\CreateTicket;
use Workdo\TimeTracker\Events\CreateTimeTracker;
use Workdo\Timesheet\Events\CreateTimesheet;
use Workdo\School\Events\CreateTimetable;
use Workdo\ToDo\Events\CreateToDo;
use Workdo\TourTravelManagement\Events\CreateTourBooking;
use Workdo\TourTravelManagement\Events\CreateTourBookingPayment;
use Workdo\TourTravelManagement\Events\CreateTourDetail;
use Workdo\TourTravelManagement\Events\CreateTourInquiry;
use Workdo\TourTravelManagement\Events\CreateTour;
use Workdo\Training\Events\CreateTrainer;
use Workdo\TourTravelManagement\Events\CreateTransportType;
use Workdo\Hrm\Events\CreateTrip;
use App\Events\CreateUser;
use Workdo\Fleet\Events\CreateVehicle;
use Workdo\Account\Events\CreateVendor;
use Workdo\VisitorManagement\Events\CreateVisitReason;
use Workdo\VisitorManagement\Events\CreateVisitor;
use App\Events\CreateWarehouse;
use Workdo\WordpressWoocommerce\Events\CreateWoocommerceProduct;
use Workdo\Workflow\Events\CreateWorkflow;
use Workdo\CMMS\Events\CreateWorkorder;
use Workdo\CMMS\Events\CreateWorkrequest;
use Workdo\ZoomMeeting\Events\CreateZoommeeting;
use Workdo\Lead\Events\DealMoved;
use Workdo\Rotas\Events\DestroyRota;
use Workdo\FixEquipment\Events\CreateLocation as EquipmentLocation;
use Workdo\FormBuilder\Events\FormBuilderConvertTo;
use Workdo\LaundryManagement\Events\LaundryRequestCreate;
use Workdo\Lead\Events\LeadConvertDeal;
use Workdo\Lead\Events\LeadMoved;
use Workdo\Hrm\Events\LeaveStatus;
use Workdo\LaundryManagement\Events\LundaryRequestInvoiceCreate;
use Workdo\SupportTicket\Events\ReplyPublicTicket;
use Workdo\SupportTicket\Events\ReplyTicket;
use Workdo\Rotas\Events\RotaleaveStatus;
use Workdo\SalesAgent\Events\SalesAgentCreate;
use Workdo\SalesAgent\Events\SalesAgentOrderCreate;
use Workdo\SalesAgent\Events\SalesAgentOrderStatusUpdated;
use Workdo\SalesAgent\Events\SalesAgentProgramCreate;
use Workdo\SalesAgent\Events\SalesAgentRequestAccept;
use Workdo\SalesAgent\Events\SalesAgentRequestReject;
use Workdo\SalesAgent\Events\SalesAgentRequestSent;
use Workdo\VCard\Events\BusinessStatus;
use Workdo\Documents\Events\StatusChangeDocument;
use Workdo\Holidayz\Events\StatusChangeRoomBooking;
use Workdo\Portfolio\Events\UpdatePortfolioStatus;
use Workdo\Rotas\Events\UpdateRota;
use Workdo\Taskly\Events\UpdateTaskStage;
use Workdo\WasteManagement\Events\WasteCollectionRequestCreate;
use Workdo\WasteManagement\Events\WasteInspectionStatusUpdate;
use Workdo\WasteManagement\Events\WastecollectionConvertedToTrip;
use Workdo\Workflow\Events\WorkflowTwilioMsg;
use Workdo\Twilio\Listeners\AddDayoffLis;
use Workdo\Twilio\Listeners\AppointmentStatusLis;
use Workdo\Twilio\Listeners\AssignActivityCultivationLis;
use Workdo\Twilio\Listeners\BankTransferPaymentStatusLis;
use Workdo\Twilio\Listeners\ChangeHotelThemeLis;
use Workdo\Twilio\Listeners\CompleteToDoLis;
use Workdo\Twilio\Listeners\ConvertToEmployeeLis;
use Workdo\Twilio\Listeners\CreateAccessoriesLis;
use Workdo\Twilio\Listeners\CreateAdmissionLis;
use Workdo\Twilio\Listeners\CreateAgricultureActivitiesLis;
use Workdo\Twilio\Listeners\CreateAgricultureCropLis;
use Workdo\Twilio\Listeners\CreateAgricultureCultivationLis;
use Workdo\Twilio\Listeners\CreateAgricultureCyclesLis;
use Workdo\Twilio\Listeners\CreateAgricultureOfficesLis;
use Workdo\Twilio\Listeners\CreateAgricultureProcessLis;
use Workdo\Twilio\Listeners\CreateAgricultureSeasonLis;
use Workdo\Twilio\Listeners\CreateAgricultureServicesLis;
use Workdo\Twilio\Listeners\CreateAgriculturefleetLis;
use Workdo\Twilio\Listeners\CreateAnnouncementLis;
use Workdo\Twilio\Listeners\CreateAppointmentLis;
use Workdo\Twilio\Listeners\CreateAppointmentsLis;
use Workdo\Twilio\Listeners\CreateAppraisalLis;
use Workdo\Twilio\Listeners\CreateArticleLis;
use Workdo\Twilio\Listeners\CreateAssetDefectiveLis;
use Workdo\Twilio\Listeners\CreateAssetDistributionLis;
use Workdo\Twilio\Listeners\CreateAssetExtraLis;
use Workdo\Twilio\Listeners\CreateAssetLis;
use Workdo\Twilio\Listeners\CreateAssetsLis;
use Workdo\Twilio\Listeners\CreateAuditLis;
use Workdo\Twilio\Listeners\CreateAvailabilityLis;
use Workdo\Twilio\Listeners\CreateAwardLis;
use Workdo\Twilio\Listeners\CreateBillLis;
use Workdo\Twilio\Listeners\CreateBlogLis;
use Workdo\Twilio\Listeners\CreateBookLis;
use Workdo\Twilio\Listeners\CreateBookingCouponLis;
use Workdo\Twilio\Listeners\CreateBookingLis;
use Workdo\Twilio\Listeners\CreateBugLis;
use Workdo\Twilio\Listeners\CreateBusinessLis;
use Workdo\Twilio\Listeners\CreateCallhubLis;
use Workdo\Twilio\Listeners\CreateCategoryLis;
use Workdo\Twilio\Listeners\CreateChallengeLis;
use Workdo\Twilio\Listeners\CreateChildLis;
use Workdo\Twilio\Listeners\CreateCleaningBookingLis;
use Workdo\Twilio\Listeners\CreateCleaningInvoiceLis;
use Workdo\Twilio\Listeners\CreateCleaningTeamLis;
use Workdo\Twilio\Listeners\CreateCmmsposLis;
use Workdo\Twilio\Listeners\CreateCommissionPlanLis;
use Workdo\Twilio\Listeners\CreateCommissionReceiptLis;
use Workdo\Twilio\Listeners\CreateCompanyPolicyLis;
use Workdo\Twilio\Listeners\CreateComponentLis;
use Workdo\Twilio\Listeners\CreateConsignmentLis;
use Workdo\Twilio\Listeners\CreateConsumablesLis;
use Workdo\Twilio\Listeners\CreateContactLis;
use Workdo\Twilio\Listeners\CreateContractLis;
use Workdo\Twilio\Listeners\CreateCourseLis;
use Workdo\Twilio\Listeners\CreateCourseOrderLis;
use Workdo\Twilio\Listeners\CreateCreativityLis;
use Workdo\Twilio\Listeners\CreateCustomPageLis;
use Workdo\Twilio\Listeners\CreateCustomerLis;
use Workdo\Twilio\Listeners\CreateDealLis;
use Workdo\Twilio\Listeners\CreateDoctorLis;
use Workdo\Twilio\Listeners\CreateDocumentsLis;
use Workdo\Twilio\Listeners\CreateEventLis;
use Workdo\Twilio\Listeners\CreateFinacialGoalLis;
use Workdo\Twilio\Listeners\CreateFixEquipComponentLis;
use Workdo\Twilio\Listeners\CreateFleetPaymentLis;
use Workdo\Twilio\Listeners\CreateFormFieldLis;
use Workdo\Twilio\Listeners\CreateFormLis;
use Workdo\Twilio\Listeners\CreateFuelLis;
use Workdo\Twilio\Listeners\CreateGoalTrackingLis;
use Workdo\Twilio\Listeners\CreateHolidayLis;
use Workdo\Twilio\Listeners\CreateHospitalAppointmentLis;
use Workdo\Twilio\Listeners\CreateHospitalMedicineLis;
use Workdo\Twilio\Listeners\CreateHotelCustomerLis;
use Workdo\Twilio\Listeners\CreateHotelLis;
use Workdo\Twilio\Listeners\CreateHotelServiceLis;
use Workdo\Twilio\Listeners\CreateIndicatorLis;
use Workdo\Twilio\Listeners\CreateInquiryLis;
use Workdo\Twilio\Listeners\CreateInspectionListLis;
use Workdo\Twilio\Listeners\CreateInspectionRequestLis;
use Workdo\Twilio\Listeners\CreateInspectionVehicleLis;
use Workdo\Twilio\Listeners\CreateInsuranceLis;
use Workdo\Twilio\Listeners\CreateInterviewScheduleLis;
use Workdo\Twilio\Listeners\CreateInvoiceLis;
use Workdo\Twilio\Listeners\CreateJobApplicationLis;
use Workdo\Twilio\Listeners\CreateJobLis;
use Workdo\Twilio\Listeners\CreateJournalAccountLis;
use Workdo\Twilio\Listeners\CreateLeadLis;
use Workdo\Twilio\Listeners\CreateLicenceLis;
use Workdo\Twilio\Listeners\CreateLocationLis;
use Workdo\Twilio\Listeners\CreateMachineLis;
use Workdo\Twilio\Listeners\CreateMaintenanceLis;
use Workdo\Twilio\Listeners\CreateMaintenancesLis;
use Workdo\Twilio\Listeners\CreateMeetingLis;
use Workdo\Twilio\Listeners\CreateMilestoneLis;
use Workdo\Twilio\Listeners\CreateMonthlyPayslipLis;
use Workdo\Twilio\Listeners\CreateNewspaperAdsLis;
use Workdo\Twilio\Listeners\CreateNewspaperAgentLis;
use Workdo\Twilio\Listeners\CreateNewspaperDistributionsLis;
use Workdo\Twilio\Listeners\CreateNewspaperJournalistInfoLis;
use Workdo\Twilio\Listeners\CreateNewspaperJournalistLis;
use Workdo\Twilio\Listeners\CreateNewspaperLis;
use Workdo\Twilio\Listeners\CreateNotesLis;
use Workdo\Twilio\Listeners\CreateParentLis;
use Workdo\Twilio\Listeners\CreatePartLis;
use Workdo\Twilio\Listeners\CreatePatientLis;
use Workdo\Twilio\Listeners\CreatePaymentLis;
use Workdo\Twilio\Listeners\CreatePersonDetailLis;
use Workdo\Twilio\Listeners\CreatePmsLis;
use Workdo\Twilio\Listeners\CreatePortfolioLis;
use Workdo\Twilio\Listeners\CreateProductLis;
use Workdo\Twilio\Listeners\CreateProjectLis;
use Workdo\Twilio\Listeners\CreatePropertyInvoiceLis;
use Workdo\Twilio\Listeners\CreatePropertyLis;
use Workdo\Twilio\Listeners\CreatePropertyUnitLis;
use Workdo\Twilio\Listeners\CreateProposalLis;
use Workdo\Twilio\Listeners\CreatePublicTicketLis;
use Workdo\Twilio\Listeners\CreatePurchaseLis;
use Workdo\Twilio\Listeners\CreatePurchaseOrderLis;
use Workdo\Twilio\Listeners\CreateQuoteLis;
use Workdo\Twilio\Listeners\CreateRatingLis;
use Workdo\Twilio\Listeners\CreateRattingLis;
use Workdo\Twilio\Listeners\CreateRepairRequestLis;
use Workdo\Twilio\Listeners\CreateRetainerLis;
use Workdo\Twilio\Listeners\CreateRevenueLis;
use Workdo\Twilio\Listeners\CreateRoomBookingLis;
use Workdo\Twilio\Listeners\CreateRoomFacilityLis;
use Workdo\Twilio\Listeners\CreateRoomLis;
use Workdo\Twilio\Listeners\CreateRotaLis;
use Workdo\Twilio\Listeners\CreateSaleOrderLis;
use Workdo\Twilio\Listeners\CreateSalesInvoiceLis;
use Workdo\Twilio\Listeners\CreateSalesOrderLis;
use Workdo\Twilio\Listeners\CreateSchoolEmployeeLis;
use Workdo\Twilio\Listeners\CreateSchoolHomeworkLis;
use Workdo\Twilio\Listeners\CreateSchoolParentLis;
use Workdo\Twilio\Listeners\CreateSchoolStudentLis;
use Workdo\Twilio\Listeners\CreateSeasonLis;
use Workdo\Twilio\Listeners\CreateSpreadsheetLis;
use Workdo\Twilio\Listeners\CreateSubjectLis;
use Workdo\Twilio\Listeners\CreateSupplierLis;
use Workdo\Twilio\Listeners\CreateTaskCommentLis;
use Workdo\Twilio\Listeners\CreateTaskLis;
use Workdo\Twilio\Listeners\CreateTemplateLis;
use Workdo\Twilio\Listeners\CreateTenantLis;
use Workdo\Twilio\Listeners\CreateTicketLis;
use Workdo\Twilio\Listeners\CreateTimeTrackerLis;
use Workdo\Twilio\Listeners\CreateTimesheetLis;
use Workdo\Twilio\Listeners\CreateTimetableLis;
use Workdo\Twilio\Listeners\CreateToDoLis;
use Workdo\Twilio\Listeners\CreateTourBookingLis;
use Workdo\Twilio\Listeners\CreateTourBookingPaymentLis;
use Workdo\Twilio\Listeners\CreateTourDetailLis;
use Workdo\Twilio\Listeners\CreateTourInquiryLis;
use Workdo\Twilio\Listeners\CreateTourLis;
use Workdo\Twilio\Listeners\CreateTrainerLis;
use Workdo\Twilio\Listeners\CreateTransportTypeLis;
use Workdo\Twilio\Listeners\CreateTripLis;
use Workdo\Twilio\Listeners\CreateUserLis;
use Workdo\Twilio\Listeners\CreateVehicleLis;
use Workdo\Twilio\Listeners\CreateVendorLis;
use Workdo\Twilio\Listeners\CreateVisitReasonLis;
use Workdo\Twilio\Listeners\CreateVisitorLis;
use Workdo\Twilio\Listeners\CreateWarehouseLis;
use Workdo\Twilio\Listeners\CreateWoocommerceProductLis;
use Workdo\Twilio\Listeners\CreateWorkflowLis;
use Workdo\Twilio\Listeners\CreateWorkorderLis;
use Workdo\Twilio\Listeners\CreateWorkrequestLis;
use Workdo\Twilio\Listeners\CreateZoommeetingLis;
use Workdo\Twilio\Listeners\DealMovedLis;
use Workdo\Twilio\Listeners\DestroyRotaLis;
use Workdo\Twilio\Listeners\EquipmentLocationLis;
use Workdo\Twilio\Listeners\FormBuilderConvertToLis;
use Workdo\Twilio\Listeners\LaundryRequestCreateLis;
use Workdo\Twilio\Listeners\LeadConvertDealLis;
use Workdo\Twilio\Listeners\LeadMovedLis;
use Workdo\Twilio\Listeners\LeaveStatusLis;
use Workdo\Twilio\Listeners\LundaryRequestInvoiceCreateLis;
use Workdo\Twilio\Listeners\ReplyPublicTicketLis;
use Workdo\Twilio\Listeners\ReplyTicketLis;
use Workdo\Twilio\Listeners\RotaleaveStatusLis;
use Workdo\Twilio\Listeners\SalesAgentCreateLis;
use Workdo\Twilio\Listeners\SalesAgentOrderCreateLis;
use Workdo\Twilio\Listeners\SalesAgentOrderStatusUpdatedLis;
use Workdo\Twilio\Listeners\SalesAgentProgramCreateLis;
use Workdo\Twilio\Listeners\SalesAgentRequestAcceptLis;
use Workdo\Twilio\Listeners\SalesAgentRequestRejectLis;
use Workdo\Twilio\Listeners\SalesAgentRequestSentLis;
use Workdo\Twilio\Listeners\StatusChangeBusinessLis;
use Workdo\Twilio\Listeners\StatusChangeDocumentLis;
use Workdo\Twilio\Listeners\StatusChangeRoomBookingLis;
use Workdo\Twilio\Listeners\UpdatePortfolioStatusLis;
use Workdo\Twilio\Listeners\UpdateRotaLis;
use Workdo\Twilio\Listeners\UpdateTaskStageLis;
use Workdo\Twilio\Listeners\WasteCollectionRequestCreateLis;
use Workdo\Twilio\Listeners\WasteInspectionStatusUpdateLis;
use Workdo\Twilio\Listeners\WastecollectionConvertedToTripLis;
use Workdo\Twilio\Listeners\WorkflowTwilioMsgLis;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        CompanySettingEvent::class => [
            CompanySettingListener::class,
        ],
        CompanySettingMenuEvent::class => [
            CompanySettingMenuListener::class,
        ],
        CreatePaymentInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        SentInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        PaymentDestroyInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        StatusChangeProposal::class => [
            StatusChangeProposalLis::class
        ],
        SentProposal::class => [
            StatusChangeProposalLis::class
        ],
        CreatePaymentRetainer::class => [
            CreatePaymentRetainerLis::class
        ],
        PaymentDestroyRetainer::class => [
            CreatePaymentRetainerLis::class
        ],
        PaypalPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytabPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CoingatePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytmPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MercadoPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        FlutterwavePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PayfastPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        StripePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MolliePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaystackPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        RazorpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SkrillPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        IyzipayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        ToyyibpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SSpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        YooKassaPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytrPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AamarPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CashfreePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        BenefitPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaddlePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MidtransPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        XenditPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        TapPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        KhaltiPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PhonePePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AuthorizeNetStatus::class => [
            CompanyPaymentLis::class
        ],
        PayHerePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaiementProPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        FedapayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CinetPayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        NepalstePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SenangPayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CybersourceStatus::class => [
            CompanyPaymentLis::class
        ],
        OzowPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        TwoCheckoutPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        EasebuzzPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AddDayoff::class => [
            AddDayoffLis::class
            ],
            AppointmentStatus::class => [
            AppointmentStatusLis::class
            ],
            AssignActivityCultivation::class => [
            AssignActivityCultivationLis::class
            ],
            BankTransferPaymentStatus::class => [
            BankTransferPaymentStatusLis::class
            ],
            ChangeHotelTheme::class => [
            ChangeHotelThemeLis::class
            ],
            CompanySettingEvent::class => [
            CompanySettingListener::class
            ],
            CompanySettingMenuEvent::class => [
            CompanySettingMenuListener::class
            ],
            CompleteToDo::class => [
            CompleteToDoLis::class
            ],
            ConvertToEmployee::class => [
            ConvertToEmployeeLis::class
            ],
            CreateAccessories::class => [
            CreateAccessoriesLis::class
            ],
            CreateAdmission::class => [
            CreateAdmissionLis::class
            ],
            CreateAgricultureActivities::class => [
            CreateAgricultureActivitiesLis::class
            ],
            CreateAgricultureCrop::class => [
            CreateAgricultureCropLis::class
            ],
            CreateAgricultureCultivation::class => [
            CreateAgricultureCultivationLis::class
            ],
            CreateAgricultureCycles::class => [
            CreateAgricultureCyclesLis::class
            ],
            CreateAgricultureOffices::class => [
            CreateAgricultureOfficesLis::class
            ],
            CreateAgricultureProcess::class => [
            CreateAgricultureProcessLis::class
            ],
            CreateAgricultureSeason::class => [
            CreateAgricultureSeasonLis::class
            ],
            CreateAgricultureServices::class => [
            CreateAgricultureServicesLis::class
            ],
            CreateAgriculturefleet::class => [
            CreateAgriculturefleetLis::class
            ],
            CreateAnnouncement::class => [
            CreateAnnouncementLis::class
            ],
            CreateAppointment::class => [
            CreateAppointmentLis::class
            ],
            CreateAppointments::class => [
            CreateAppointmentsLis::class
            ],
            CreateAppraisal::class => [
            CreateAppraisalLis::class
            ],
            CreateArticle::class => [
            CreateArticleLis::class
            ],
            CreateAssetDefective::class => [
            CreateAssetDefectiveLis::class
            ],
            CreateAssetDistribution::class => [
            CreateAssetDistributionLis::class
            ],
            CreateAssetExtra::class => [
            CreateAssetExtraLis::class
            ],
            CreateAsset::class => [
            CreateAssetLis::class
            ],
            CreateAssets::class => [
            CreateAssetsLis::class
            ],
            CreateAudit::class => [
            CreateAuditLis::class
            ],
            CreateAvailability::class => [
            CreateAvailabilityLis::class
            ],
            CreateAward::class => [
            CreateAwardLis::class
            ],
            CreateBill::class => [
            CreateBillLis::class
            ],
            CreateBlog::class => [
            CreateBlogLis::class
            ],
            CreateBook::class => [
            CreateBookLis::class
            ],
            CreateBookingCoupon::class => [
            CreateBookingCouponLis::class
            ],
            CreateBooking::class => [
            CreateBookingLis::class
            ],
            CreateBug::class => [
            CreateBugLis::class
            ],
            CreateBusiness::class => [
            CreateBusinessLis::class
            ],
            CallhubTwilioMsg::class => [
            CreateCallhubLis::class
            ],
            CreateCategory::class => [
            CreateCategoryLis::class
            ],
            CreateChallenge::class => [
            CreateChallengeLis::class
            ],
            CreateChild::class => [
            CreateChildLis::class
            ],
            CreateCleaningBooking::class => [
            CreateCleaningBookingLis::class
            ],
            CreateCleaningInvoice::class => [
            CreateCleaningInvoiceLis::class
            ],
            CreateCleaningTeam::class => [
            CreateCleaningTeamLis::class
            ],
            CreateCmmspos::class => [
            CreateCmmsposLis::class
            ],
            CreateCommissionPlan::class => [
            CreateCommissionPlanLis::class
            ],
            CreateCommissionReceipt::class => [
            CreateCommissionReceiptLis::class
            ],
            CreateCompanyPolicy::class => [
            CreateCompanyPolicyLis::class
            ],
            CreateComponent::class => [
            CreateComponentLis::class
            ],
            CreateConsignment::class => [
            CreateConsignmentLis::class
            ],
            CreateConsumables::class => [
            CreateConsumablesLis::class
            ],
            CreateContact::class => [
            CreateContactLis::class
            ],
            CreateContract::class => [
            CreateContractLis::class
            ],
            CreateCourse::class => [
            CreateCourseLis::class
            ],
            CreateCourseOrder::class => [
            CreateCourseOrderLis::class
            ],
            CreateCreativity::class => [
            CreateCreativityLis::class
            ],
            CreateCustomPage::class => [
            CreateCustomPageLis::class
            ],
            CreateCustomer::class => [
            CreateCustomerLis::class
            ],
            CreateDeal::class => [
            CreateDealLis::class
            ],
            CreateDoctor::class => [
            CreateDoctorLis::class
            ],
            CreateDocuments::class => [
            CreateDocumentsLis::class
            ],
            CreateEvent::class => [
            CreateEventLis::class
            ],
            CreateFinacialGoal::class => [
            CreateFinacialGoalLis::class
            ],
            CreateFixEquipComponent::class => [
            CreateFixEquipComponentLis::class
            ],
            CreateFleetPayment::class => [
            CreateFleetPaymentLis::class
            ],
            CreateFormField::class => [
            CreateFormFieldLis::class
            ],
            CreateForm::class => [
            CreateFormLis::class
            ],
            CreateFuel::class => [
            CreateFuelLis::class
            ],
            CreateGoalTracking::class => [
            CreateGoalTrackingLis::class
            ],
            CreateHolidays::class => [
            CreateHolidayLis::class
            ],
            CreateHospitalAppointment::class => [
            CreateHospitalAppointmentLis::class
            ],
            CreateHospitalMedicine::class => [
            CreateHospitalMedicineLis::class
            ],
            CreateHotelCustomer::class => [
            CreateHotelCustomerLis::class
            ],
            CreateHotel::class => [
            CreateHotelLis::class
            ],
            CreateHotelService::class => [
            CreateHotelServiceLis::class
            ],
            CreateIndicator::class => [
            CreateIndicatorLis::class
            ],
            CreateInquiry::class => [
            CreateInquiryLis::class
            ],
            CreateInspectionList::class => [
            CreateInspectionListLis::class
            ],
            CreateInspectionRequest::class => [
            CreateInspectionRequestLis::class
            ],
            CreateInspectionVehicle::class => [
            CreateInspectionVehicleLis::class
            ],
            CreateInsurance::class => [
            CreateInsuranceLis::class
            ],
            CreateInterviewSchedule::class => [
            CreateInterviewScheduleLis::class
            ],
            CreateInvoice::class => [
            CreateInvoiceLis::class
            ],
            CreateJobApplication::class => [
            CreateJobApplicationLis::class
            ],
            CreateJob::class => [
            CreateJobLis::class
            ],
            CreateJournalAccount::class => [
            CreateJournalAccountLis::class
            ],
            CreateLead::class => [
            CreateLeadLis::class
            ],
            CreateLicence::class => [
            CreateLicenceLis::class
            ],
            CreateLocation::class => [
            CreateLocationLis::class
            ],
            CreateMachine::class => [
            CreateMachineLis::class
            ],
            CreateMaintenance::class => [
            CreateMaintenanceLis::class
            ],
            CreateMaintenances::class => [
            CreateMaintenancesLis::class
            ],
            CreateMeeting::class => [
            CreateMeetingLis::class
            ],
            CreateMilestone::class => [
            CreateMilestoneLis::class
            ],
            CreateMonthlyPayslip::class => [
            CreateMonthlyPayslipLis::class
            ],
            CreateNewspaperAds::class => [
            CreateNewspaperAdsLis::class
            ],
            CreateNewspaperAgent::class => [
            CreateNewspaperAgentLis::class
            ],
            CreateNewspaperDistributions::class => [
            CreateNewspaperDistributionsLis::class
            ],
            CreateNewspaperJournalistInfo::class => [
            CreateNewspaperJournalistInfoLis::class
            ],
            CreateNewspaperJournalist::class => [
            CreateNewspaperJournalistLis::class
            ],
            CreateNewspaper::class => [
            CreateNewspaperLis::class
            ],
            CreateNotes::class => [
            CreateNotesLis::class
            ],
            CreateParent::class => [
            CreateParentLis::class
            ],
            CreatePart::class => [
            CreatePartLis::class
            ],
            CreatePatient::class => [
            CreatePatientLis::class
            ],
            CreatePayment::class => [
            CreatePaymentLis::class
            ],
            CreatePersonDetail::class => [
            CreatePersonDetailLis::class
            ],
            CreatePms::class => [
            CreatePmsLis::class
            ],
            CreatePortfolio::class => [
            CreatePortfolioLis::class
            ],
            CreateProduct::class => [
            CreateProductLis::class
            ],
            CreateProject::class => [
            CreateProjectLis::class
            ],
            CreatePropertyInvoice::class => [
            CreatePropertyInvoiceLis::class
            ],
            CreateProperty::class => [
            CreatePropertyLis::class
            ],
            CreatePropertyUnit::class => [
            CreatePropertyUnitLis::class
            ],
            CreateProposal::class => [
            CreateProposalLis::class
            ],
            CreatePublicTicket::class => [
            CreatePublicTicketLis::class
            ],
            CreatePurchase::class => [
            CreatePurchaseLis::class
            ],
            CreatePurchaseOrder::class => [
            CreatePurchaseOrderLis::class
            ],
            CreateQuote::class => [
            CreateQuoteLis::class
            ],
            CreateRating::class => [
            CreateRatingLis::class
            ],
            CreateRatting::class => [
            CreateRattingLis::class
            ],
            CreateRepairRequest::class => [
            CreateRepairRequestLis::class
            ],
            CreateRetainer::class => [
            CreateRetainerLis::class
            ],
            CreateRevenue::class => [
            CreateRevenueLis::class
            ],
            CreateRoomBooking::class => [
            CreateRoomBookingLis::class
            ],
            CreateRoomFacility::class => [
            CreateRoomFacilityLis::class
            ],
            CreateRoom::class => [
            CreateRoomLis::class
            ],
            CreateRota::class => [
            CreateRotaLis::class
            ],
            CreateSaleOrder::class => [
            CreateSaleOrderLis::class
            ],
            CreateSalesInvoice::class => [
            CreateSalesInvoiceLis::class
            ],
            CreateSalesOrder::class => [
            CreateSalesOrderLis::class
            ],
            CreateSchoolEmployee::class => [
            CreateSchoolEmployeeLis::class
            ],
            CreateSchoolHomework::class => [
            CreateSchoolHomeworkLis::class
            ],
            CreateSchoolParent::class => [
            CreateSchoolParentLis::class
            ],
            CreateSchoolStudent::class => [
            CreateSchoolStudentLis::class
            ],
            CreateSeason::class => [
            CreateSeasonLis::class
            ],
            CreateSpreadsheet::class => [
            CreateSpreadsheetLis::class
            ],
            CreateSubject::class => [
            CreateSubjectLis::class
            ],
            CreateSupplier::class => [
            CreateSupplierLis::class
            ],
            CreateTaskComment::class => [
            CreateTaskCommentLis::class
            ],
            CreateTask::class => [
            CreateTaskLis::class
            ],
            CreateTemplate::class => [
            CreateTemplateLis::class
            ],
            CreateTenant::class => [
            CreateTenantLis::class
            ],
            CreateTicket::class => [
            CreateTicketLis::class
            ],
            CreateTimeTracker::class => [
            CreateTimeTrackerLis::class
            ],
            CreateTimesheet::class => [
            CreateTimesheetLis::class
            ],
            CreateTimetable::class => [
            CreateTimetableLis::class
            ],
            CreateToDo::class => [
            CreateToDoLis::class
            ],
            CreateTourBooking::class => [
            CreateTourBookingLis::class
            ],
            CreateTourBookingPayment::class => [
            CreateTourBookingPaymentLis::class
            ],
            CreateTourDetail::class => [
            CreateTourDetailLis::class
            ],
            CreateTourInquiry::class => [
            CreateTourInquiryLis::class
            ],
            CreateTour::class => [
            CreateTourLis::class
            ],
            CreateTrainer::class => [
            CreateTrainerLis::class
            ],
            CreateTransportType::class => [
            CreateTransportTypeLis::class
            ],
            CreateTrip::class => [
            CreateTripLis::class
            ],
            CreateUser::class => [
            CreateUserLis::class
            ],
            CreateVehicle::class => [
            CreateVehicleLis::class
            ],
            CreateVendor::class => [
            CreateVendorLis::class
            ],
            CreateVisitReason::class => [
            CreateVisitReasonLis::class
            ],
            CreateVisitor::class => [
            CreateVisitorLis::class
            ],
            CreateWarehouse::class => [
            CreateWarehouseLis::class
            ],
            CreateWoocommerceProduct::class => [
            CreateWoocommerceProductLis::class
            ],
            CreateWorkflow::class => [
            CreateWorkflowLis::class
            ],
            CreateWorkorder::class => [
            CreateWorkorderLis::class
            ],
            CreateWorkrequest::class => [
            CreateWorkrequestLis::class
            ],
            CreateZoommeeting::class => [
            CreateZoommeetingLis::class
            ],
            DealMoved::class => [
            DealMovedLis::class
            ],
            DestroyRota::class => [
            DestroyRotaLis::class
            ],
            EquipmentLocation::class => [
            EquipmentLocationLis::class
            ],
            FormBuilderConvertTo::class => [
            FormBuilderConvertToLis::class
            ],
            LaundryRequestCreate::class => [
            LaundryRequestCreateLis::class
            ],
            LeadConvertDeal::class => [
            LeadConvertDealLis::class
            ],
            LeadMoved::class => [
            LeadMovedLis::class
            ],
            LeaveStatus::class => [
            LeaveStatusLis::class
            ],
            LundaryRequestInvoiceCreate::class => [
            LundaryRequestInvoiceCreateLis::class
            ],
            ReplyPublicTicket::class => [
            ReplyPublicTicketLis::class
            ],
            ReplyTicket::class => [
            ReplyTicketLis::class
            ],
            RotaleaveStatus::class => [
            RotaleaveStatusLis::class
            ],
            SalesAgentCreate::class => [
            SalesAgentCreateLis::class
            ],
            SalesAgentOrderCreate::class => [
            SalesAgentOrderCreateLis::class
            ],
            SalesAgentOrderStatusUpdated::class => [
            SalesAgentOrderStatusUpdatedLis::class
            ],
            SalesAgentProgramCreate::class => [
            SalesAgentProgramCreateLis::class
            ],
            SalesAgentRequestAccept::class => [
            SalesAgentRequestAcceptLis::class
            ],
            SalesAgentRequestReject::class => [
            SalesAgentRequestRejectLis::class
            ],
            SalesAgentRequestSent::class => [
            SalesAgentRequestSentLis::class
            ],
            BusinessStatus::class => [
            StatusChangeBusinessLis::class
            ],
            StatusChangeDocument::class => [
            StatusChangeDocumentLis::class
            ],
            StatusChangeRoomBooking::class => [
            StatusChangeRoomBookingLis::class
            ],
            UpdatePortfolioStatus::class => [
            UpdatePortfolioStatusLis::class
            ],
            UpdateRota::class => [
            UpdateRotaLis::class
            ],
            UpdateTaskStage::class => [
            UpdateTaskStageLis::class
            ],
            WasteCollectionRequestCreate::class => [
            WasteCollectionRequestCreateLis::class
            ],
            WasteInspectionStatusUpdate::class => [
            WasteInspectionStatusUpdateLis::class
            ],
            WastecollectionConvertedToTrip::class => [
            WastecollectionConvertedToTripLis::class
            ],
            WorkflowTwilioMsg::class => [
            WorkflowTwilioMsgLis::class
            ],
    ];

    /**
     * Get the listener directories that should be used to discover events.
     *
     * @return array
     */
    protected function discoverEventsWithin()
    {
        return [
            __DIR__ . '/../Listeners',
        ];
    }
}
