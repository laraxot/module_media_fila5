---
title: "INDEX contratti — Media"
type: index
module: Media
status: active
created: 2026-11-23
updated: 2026-12-24
qmd: "media contracts index copertura invarianti pest group"
---

# Indice dei contratti — Media

Un contratto per ognuna delle 51 Action di `app/Actions` piu' uno per le interfacce di `app/Contracts`. Formato, copertura e
backlog: [README.md](README.md). «Provate» = invarianti con un `->group('<ID>')` nei test su totale; comando, da `laravel/`:
`vendor/bin/pest Modules/Media/tests --group=<ID>`.

| Contratto | Classe (`Modules\Media\...`) | Invarianti | Provate |
|---|---|---|---|
| [attach-media-action](operazioni-generali.md#attach-media-action-1c022eebbf) | `Actions\AttachMediaAction` | `ATTACH-MEDIA-INV-1` | 0/1 |
| [base-s3-action](s3.md#base-s3-action-e769b51387) | `Actions\S3\BaseS3Action` | `BASE-S3-INV-1`..`2` | 0/2 |
| [build-config-debug-data-action](diagnostic.md#build-config-debug-data-action-bb492f582d) | `Actions\Diagnostic\S3\BuildConfigDebugDataAction` | `BUILD-CONFIG-DEBUG-DATA-INV-1`..`2` | 0/2 |
| [check-bucket-policy-action](diagnostic.md#check-bucket-policy-action-df3482dc12) | `Actions\Diagnostic\S3\CheckBucketPolicyAction` | `CHECK-BUCKET-POLICY-INV-1`..`2` | 0/2 |
| [check-file-exists-action](s3.md#check-file-exists-action-a69c302cf8) | `Actions\S3\CheckFileExistsAction` | `CHECK-FILE-EXISTS-INV-1`..`2` | 0/2 |
| [convert-srt-to-vtt-action](subtitle.md#convert-srt-to-vtt-action-8570cb3c6e) | `Actions\Subtitle\ConvertSrtToVttAction` | `CONVERT-SRT-TO-VTT-INV-1`..`2` | 2/2 |
| [convert-video-action](video.md#convert-video-action-9c396a4815) | `Actions\Video\ConvertVideoAction` | `CONVERT-VIDEO-INV-1`..`2` | 0/2 |
| [convert-video-by-convert-data-action](video.md#convert-video-by-convert-data-action-be886b9349) | `Actions\Video\ConvertVideoByConvertDataAction` | `CONVERT-VIDEO-BY-CONVERT-DATA-INV-1`..`3` | 1/3 |
| [convert-video-by-media-convert-action](video.md#convert-video-by-media-convert-action-38e07e7527) | `Actions\Video\ConvertVideoByMediaConvertAction` | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1`..`4` | 2/4 |
| [create-filesystem-s3-client-action](diagnostic.md#create-filesystem-s3-client-action-0e4e370698) | `Actions\Diagnostic\Aws\CreateFilesystemS3ClientAction` | `CREATE-FILESYSTEM-S3-CLIENT-INV-1`..`2` | 0/2 |
| [create-filesystem-sts-client-action](diagnostic.md#create-filesystem-sts-client-action-c9360f7b77) | `Actions\Diagnostic\Aws\CreateFilesystemStsClientAction` | `CREATE-FILESYSTEM-STS-CLIENT-INV-1` | 0/1 |
| [delete-file-action](s3.md#delete-file-action-6776c726b8) | `Actions\S3\DeleteFileAction` | `DELETE-FILE-INV-1`..`2` | 0/2 |
| [extract-subtitle-plain-text-action](subtitle.md#extract-subtitle-plain-text-action-3a6d6cff69) | `Actions\Subtitle\ExtractSubtitlePlainTextAction` | `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1`..`2` | 1/2 |
| [format-debug-output-action](diagnostic.md#format-debug-output-action-442ce98e05) | `Actions\Diagnostic\S3\FormatDebugOutputAction` | `FORMAT-DEBUG-OUTPUT-INV-1`..`3` | 2/3 |
| [generate-temporary-upload-path-action](operazioni-generali.md#generate-temporary-upload-path-action-e92da54941) | `Actions\GenerateTemporaryUploadPathAction` | `MEDIA-PATH-INV-1`..`4` | 3/4 |
| [get-attachments-schema-action](operazioni-generali.md#get-attachments-schema-action-697965ce45) | `Actions\GetAttachmentsSchemaAction` | `GET-ATTACHMENTS-SCHEMA-INV-1`..`4` | 2/4 |
| [get-aws-config-snapshot-action](diagnostic.md#get-aws-config-snapshot-action-b4febe75ea) | `Actions\Diagnostic\Aws\GetAwsConfigSnapshotAction` | `GET-AWS-CONFIG-SNAPSHOT-INV-1`..`2` | 0/2 |
| [get-aws-s3-error-solution-action](diagnostic.md#get-aws-s3-error-solution-action-ba078320c9) | `Actions\Diagnostic\Aws\GetAwsS3ErrorSolutionAction` | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1`..`2` | 2/2 |
| [get-cloud-front-signed-url-action](operazioni-generali.md#get-cloud-front-signed-url-action-e85731bc8a) | `Actions\CloudFront\GetCloudFrontSignedUrlAction` | `GET-CLOUD-FRONT-SIGNED-URL-INV-1`..`2` | 0/2 |
| [get-effective-upload-limit-action](operazioni-generali.md#get-effective-upload-limit-action-313f717670) | `Actions\Upload\GetEffectiveUploadLimitAction` | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`..`4` | 3/4 |
| [get-file-info-action](s3.md#get-file-info-action-22aea0d952) | `Actions\S3\GetFileInfoAction` | `GET-FILE-INFO-INV-1`..`2` | 0/2 |
| [get-filesystem-adapter-action](operazioni-generali.md#get-filesystem-adapter-action-36239f4402) | `Actions\Storage\GetFilesystemAdapterAction` | `GET-FILESYSTEM-ADAPTER-INV-1` | 0/1 |
| [get-media-exporter-action](operazioni-generali.md#get-media-exporter-action-88230c884e) | `Actions\Ffmpeg\GetMediaExporterAction` | `RESOLVE-MEDIA-EXPORTER-INV-1`..`2` | 2/2 |
| [get-temporary-upload-conversion-path-action](temporary-upload.md#get-temporary-upload-conversion-path-action-e5a73690a9) | `Actions\TemporaryUpload\GetTemporaryUploadConversionPathAction` | `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1`..`2` | 0/2 |
| [get-temporary-upload-path-action](temporary-upload.md#get-temporary-upload-path-action-3f093784e4) | `Actions\TemporaryUpload\GetTemporaryUploadPathAction` | `GET-TEMPORARY-UPLOAD-PATH-INV-1`..`2` | 0/2 |
| [get-temporary-upload-responsive-path-action](temporary-upload.md#get-temporary-upload-responsive-path-action-42725aa7a5) | `Actions\TemporaryUpload\GetTemporaryUploadResponsivePathAction` | `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1`..`2` | 0/2 |
| [get-video-duration-action](video.md#get-video-duration-action-bc434c84b3) | `Actions\Video\GetVideoDurationAction` | `GET-VIDEO-DURATION-INV-1` | 0/1 |
| [get-video-frame-content-action](video.md#get-video-frame-content-action-1bb42337b3) | `Actions\Video\GetVideoFrameContentAction` | `GET-VIDEO-FRAME-CONTENT-INV-1`..`2` | 0/2 |
| [get-video-screenshot-action](video.md#get-video-screenshot-action-8b840c56fe) | `Actions\Video\GetVideoScreenshotAction` | `GET-VIDEO-SCREENSHOT-INV-1` | 0/1 |
| [merge](image.md#merge-bea6d0bea8) | `Actions\Image\Merge` | `MERGE-INV-1`..`3` | 0/3 |
| [parse-subtitle-xml-action](subtitle.md#parse-subtitle-xml-action-b3c161973f) | `Actions\Subtitle\ParseSubtitleXmlAction` | `PARSE-SUBTITLE-XML-INV-1`..`3` | 3/3 |
| [path-generator](operazioni-generali.md#path-generator-1bc02dbf86) | `Contracts\PathGenerator` | `PATH-GENERATOR-INV-1`..`2` | 0/2 |
| [run-full-aws-diagnostic-action](diagnostic.md#run-full-aws-diagnostic-action-f88a2ed221) | `Actions\Diagnostic\Aws\RunFullAwsDiagnosticAction` | `RUN-FULL-AWS-DIAGNOSTIC-INV-1` | 0/1 |
| [run-s3-save-test-action](diagnostic.md#run-s3-save-test-action-d8e24db5ee) | `Actions\Diagnostic\S3\RunS3SaveTestAction` | `RUN-S3-SAVE-TEST-INV-1`..`2` | 0/2 |
| [save-attachments-action](operazioni-generali.md#save-attachments-action-1bd1cc06d1) | `Actions\SaveAttachmentsAction` | `MEDIA-ATTACH-INV-1`..`5` | 2/5 |
| [stream-video-action](operazioni-generali.md#stream-video-action-be4d5246ae) | `Actions\Stream\StreamVideoAction` | `STREAM-VIDEO-INV-1`..`4` | 0/4 |
| [strip-image-metadata-action](image.md#strip-image-metadata-action-4f53c820ec) | `Actions\Image\StripImageMetadataAction` | `MEDIA-STRIP-INV-1`..`5` | 5/5 |
| [svg-exists-action](image.md#svg-exists-action-be7d3201b6) | `Actions\Image\SvgExistsAction` | `SVG-EXISTS-INV-1`..`3` | 0/3 |
| [test-bucket-permissions-action](diagnostic.md#test-bucket-permissions-action-ed6c741563) | `Actions\Diagnostic\S3\TestBucketPermissionsAction` | `TEST-BUCKET-PERMISSIONS-INV-1`..`2` | 0/2 |
| [test-cloud-front-config-action](diagnostic.md#test-cloud-front-config-action-eae44023a8) | `Actions\Diagnostic\Aws\TestCloudFrontConfigAction` | `TEST-CLOUD-FRONT-CONFIG-INV-1`..`2` | 0/2 |
| [test-cloud-front-connection-action](diagnostic.md#test-cloud-front-connection-action-facadbaf50) | `Actions\Diagnostic\S3\TestCloudFrontConnectionAction` | `TEST-CLOUD-FRONT-CONNECTION-INV-1`..`2` | 0/2 |
| [test-cloud-front-signed-urls-action](diagnostic.md#test-cloud-front-signed-urls-action-d60eccc07a) | `Actions\Diagnostic\Aws\TestCloudFrontSignedUrlsAction` | `TEST-CLOUD-FRONT-SIGNED-URLS-INV-1`..`2` | 0/2 |
| [test-connection-details-action](diagnostic.md#test-connection-details-action-6035ce829f) | `Actions\Diagnostic\S3\TestConnectionDetailsAction` | `TEST-CONNECTION-DETAILS-INV-1`..`2` | 0/2 |
| [test-credentials-action](diagnostic.md#test-credentials-action-536f2c9d61) | `Actions\Diagnostic\S3\TestCredentialsAction` | `TEST-CREDENTIALS-INV-1`..`2` | 0/2 |
| [test-file-upload-download-action](diagnostic.md#test-file-upload-download-action-8d43478d0c) | `Actions\Diagnostic\S3\TestFileUploadDownloadAction` | `TEST-FILE-UPLOAD-DOWNLOAD-INV-1`..`2` | 0/2 |
| [test-iam-credentials-action](diagnostic.md#test-iam-credentials-action-3b3e7d9968) | `Actions\Diagnostic\Aws\TestIamCredentialsAction` | `TEST-IAM-CREDENTIALS-INV-1`..`2` | 0/2 |
| [test-iam-policies-action](diagnostic.md#test-iam-policies-action-b830edd5bc) | `Actions\Diagnostic\Aws\TestIamPoliciesAction` | `TEST-IAM-POLICIES-INV-1` | 0/1 |
| [test-s3-connection-action](diagnostic.md#test-s3-connection-action-8ad477aeed) | `Actions\Diagnostic\Aws\TestS3ConnectionAction` | `TEST-S3-CONNECTION-INV-1`..`2` | 0/2 |
| [test-s3-file-operations-action](diagnostic.md#test-s3-file-operations-action-f38b4dbe88) | `Actions\Diagnostic\Aws\TestS3FileOperationsAction` | `TEST-S3-FILE-OPERATIONS-INV-1`..`2` | 0/2 |
| [test-s3-permissions-action](diagnostic.md#test-s3-permissions-action-edc8574422) | `Actions\Diagnostic\Aws\TestS3PermissionsAction` | `TEST-S3-PERMISSIONS-INV-1` | 0/1 |
| [update-model-subtitle-field-action](subtitle.md#update-model-subtitle-field-action-e6da04f238) | `Actions\Subtitle\UpdateModelSubtitleFieldAction` | `UPDATE-MODEL-SUBTITLE-FIELD-INV-1` | 1/1 |
| [upload-file-action](s3.md#upload-file-action-401725cff0) | `Actions\S3\UploadFileAction` | `UPLOAD-FILE-INV-1`..`3` | 0/3 |

Totale: 31/117 invarianti provate.

## Altre voci

- Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.
