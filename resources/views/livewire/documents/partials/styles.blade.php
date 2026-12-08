    <style>
        .documents-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .documents-title h4 {
            margin: 0;
            font-weight: 700;
        }

        .documents-title small {
            color: #6b7280;
        }

        .documents-actions a {
            margin-left: 6px;
        }

        .document-folder {
            margin-bottom: 12px;
            padding: 12px 14px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .document-folder-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .document-folder-header a {
            font-weight: 700;
        }

        .documents-list {
            margin-top: 10px;
        }

        .doc-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 15px;
            margin-bottom: 9px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-left: 5px solid #28a745;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .doc-card.doc-expired {
            border-left-color: #dc3545;
            background: #fff8f8;
        }

        .doc-card.doc-warning {
            border-left-color: #ffc107;
            background: #fffdf5;
        }

        .doc-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f4f6;
            border-radius: 10px;
            font-size: 19px;
        }

        .doc-main {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }

        .doc-name {
            min-width: 0;
        }

        .doc-name a {
            font-weight: 700;
        }

        .doc-file-name {
            display: block;
            max-width: 420px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .doc-meta {
            min-width: 250px;
            text-align: right;
        }

        .doc-actions {
            min-width: 60px;
            text-align: right;
        }

        .doc-actions a {
            margin-left: 8px;
        }

        .empty-docs {
            padding: 30px;
            text-align: center;
            color: #6b7280;
            background: #fff;
            border: 1px dashed #d1d5db;
            border-radius: 10px;
        }

        .documents-pagination {
            margin-top: 18px;
            padding: 12px 0;
            display: flex;
            justify-content: flex-end;
        }

        .documents-pagination nav {
            margin-bottom: 0;
        }

        @media(max-width: 768px) {
            .documents-toolbar,
            .doc-card,
            .doc-main {
                display: block;
            }

            .documents-actions,
            .doc-meta,
            .doc-actions {
                text-align: left;
                margin-top: 10px;
            }

            .doc-icon {
                margin-bottom: 8px;
            }

            .documents-pagination {
                justify-content: flex-start;
            }
        }
    </style>
