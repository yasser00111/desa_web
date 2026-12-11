<?php

namespace App\Modules;

use App\Models\AgricultureCommodity;
use App\Models\AgricultureGroup;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\BackupLog;
use App\Models\Budget;
use App\Models\BudgetCategory;
use App\Models\BudgetDetail;
use App\Models\BudgetDocument;
use App\Models\BudgetFundingSource;
use App\Models\BudgetRealization;
use App\Models\Bumdes;
use App\Models\BumdesUnit;
use App\Models\ChatbotConversation;
use App\Models\ChatbotFaq;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotMessage;
use App\Models\CitizenAspiration;
use App\Models\CommunityGroup;
use App\Models\CompetitionAspect;
use App\Models\CompetitionEvaluation;
use App\Models\CompetitionIndicator;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\CulturalActivity;
use App\Models\DevelopmentDocument;
use App\Models\DevelopmentPhoto;
use App\Models\DevelopmentProgress;
use App\Models\DevelopmentProject;
use App\Models\ExternalServiceLink;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\LoginHistory;
use App\Models\MapBoundary;
use App\Models\MapCategory;
use App\Models\MapLocation;
use App\Models\MediaFile;
use App\Models\MeetingDocument;
use App\Models\MeetingParticipant;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\PlanningDocument;
use App\Models\PopulationStatistic;
use App\Models\Potential;
use App\Models\PotentialCategory;
use App\Models\PpidDocument;
use App\Models\PpidRequest;
use App\Models\PpidRequestHistory;
use App\Models\PublicInformationCategory;
use App\Models\PublicSurvey;
use App\Models\Service;
use App\Models\ServiceProcedure;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use App\Models\ServiceRequirement;
use App\Models\ServiceStatusHistory;
use App\Models\ServiceTemplate;
use App\Models\SurveyAnswer;
use App\Models\SurveyQuestion;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\UmkmProduct;
use App\Models\User;
use App\Models\Village;
use App\Models\VillageBoundary;
use App\Models\VillageDataCategory;
use App\Models\VillageDataRecord;
use App\Models\VillageGroup;
use App\Models\VillageHistory;
use App\Models\VillageIndex;
use App\Models\VillageIndexIndicator;
use App\Models\VillageInstitution;
use App\Models\VillageMeeting;
use App\Models\VillageMission;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use App\Models\VillageStatistic;
use App\Models\VillageVision;
use App\Models\WebsiteSetting;
use Spatie\Permission\Models\Role;

/**
 * Peta modul -> permission Spatie.
 *
 * Dipakai oleh kebijakan terpusat untuk menentukan hak akses CRUD admin.
 */
class ModulePermissions
{
    /**
     * @return array<class-string, string>
     */
    public static function map(): array
    {
        return [
            Village::class => 'manage_village_profile',
            VillageProfile::class => 'manage_village_profile',
            VillageHistory::class => 'manage_village_history',
            VillageVision::class => 'manage_village_profile',
            VillageMission::class => 'manage_village_profile',
            VillageOfficial::class => 'manage_village_officials',
            VillageInstitution::class => 'manage_village_institutions',
            VillageBoundary::class => 'manage_village_profile',

            VillageStatistic::class => 'manage_statistics',
            PopulationStatistic::class => 'manage_statistics',
            VillageDataCategory::class => 'manage_sid_data',
            VillageDataRecord::class => 'manage_sid_data',
            VillageGroup::class => 'manage_sid_data',
            VillageIndex::class => 'manage_village_indexes',
            VillageIndexIndicator::class => 'manage_village_indexes',

            Budget::class => 'manage_budgets',
            BudgetCategory::class => 'manage_budgets',
            BudgetDetail::class => 'manage_budgets',
            BudgetRealization::class => 'manage_realizations',
            BudgetFundingSource::class => 'manage_budgets',
            BudgetDocument::class => 'manage_budgets',
            PlanningDocument::class => 'manage_planning_documents',
            DevelopmentProject::class => 'manage_development_projects',
            DevelopmentProgress::class => 'manage_development_projects',
            DevelopmentDocument::class => 'manage_development_projects',
            DevelopmentPhoto::class => 'manage_development_projects',
            PublicInformationCategory::class => 'manage_ppid_documents',
            PpidDocument::class => 'manage_ppid_documents',

            Service::class => 'manage_services',
            ServiceRequirement::class => 'manage_services',
            ServiceProcedure::class => 'manage_services',
            ServiceTemplate::class => 'manage_services',
            ServiceRequest::class => 'process_service_requests',
            ServiceRequestFile::class => 'process_service_requests',
            ServiceStatusHistory::class => 'process_service_requests',
            Complaint::class => 'manage_complaints',
            ComplaintResponse::class => 'manage_complaints',
            PpidRequest::class => 'process_ppid_requests',
            PpidRequestHistory::class => 'process_ppid_requests',

            PotentialCategory::class => 'manage_potentials',
            Potential::class => 'manage_potentials',
            AgricultureGroup::class => 'manage_agriculture',
            AgricultureCommodity::class => 'manage_agriculture',
            Umkm::class => 'manage_umkm_bumdes',
            UmkmProduct::class => 'manage_umkm_bumdes',
            Bumdes::class => 'manage_umkm_bumdes',
            BumdesUnit::class => 'manage_umkm_bumdes',
            Tourism::class => 'manage_tourism_culture',
            CulturalActivity::class => 'manage_tourism_culture',
            CommunityGroup::class => 'manage_tourism_culture',
            MapCategory::class => 'manage_digital_maps',
            MapLocation::class => 'manage_digital_maps',
            MapBoundary::class => 'manage_digital_maps',
            ExternalServiceLink::class => 'manage_settings',

            News::class => 'manage_news',
            NewsCategory::class => 'manage_news',
            Agenda::class => 'manage_agendas',
            Gallery::class => 'manage_galleries',
            GalleryCategory::class => 'manage_galleries',
            MediaFile::class => 'manage_galleries',

            CitizenAspiration::class => 'moderate_aspirations',
            PublicSurvey::class => 'manage_surveys_meetings',
            SurveyQuestion::class => 'manage_surveys_meetings',
            SurveyAnswer::class => 'manage_surveys_meetings',
            VillageMeeting::class => 'manage_surveys_meetings',
            MeetingParticipant::class => 'manage_surveys_meetings',
            MeetingDocument::class => 'manage_surveys_meetings',
            ChatbotKnowledge::class => 'manage_chatbot',
            ChatbotFaq::class => 'manage_chatbot',
            ChatbotConversation::class => 'manage_chatbot',
            ChatbotMessage::class => 'manage_chatbot',

            User::class => 'manage_users',
            Role::class => 'manage_roles_permissions',
            AuditLog::class => 'view_audit_logs',
            LoginHistory::class => 'view_audit_logs',
            BackupLog::class => 'manage_backups',
            WebsiteSetting::class => 'manage_settings',
            CompetitionAspect::class => 'manage_competition_evaluation',
            CompetitionIndicator::class => 'manage_competition_evaluation',
            CompetitionEvaluation::class => 'manage_competition_evaluation',
        ];
    }

    public static function for(string $modelClass): ?string
    {
        return static::map()[$modelClass] ?? null;
    }
}
