import { Head, Link, useForm } from '@inertiajs/react';
import { CalendarDays, LibraryBig, Plus } from 'lucide-react';
import { useState } from 'react';
import { ClassroomFilters } from '@/components/classroom-filters';
import type { ClassroomFilterValues } from '@/components/classroom-filters';
import { SessionFormDialog } from '@/components/session-form-dialog';
import type { EditableSession } from '@/components/session-form-dialog';
import { SessionThumbnail } from '@/components/session-thumbnail';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { dashboard } from '@/routes';
import { index as classroom } from '@/routes/admin/classroom';
import {
    archive,
    publish,
    restore,
    store,
    unpublish,
    update,
} from '@/routes/admin/sessions';
import { show as showSession } from '@/routes/sessions';

type Recording = EditableSession & {
    is_published: boolean;
    is_archived: boolean;
    resources_count: number;
    video_thumbnail_url: string | null;
};

type LifecycleAction = 'publish' | 'unpublish' | 'archive' | 'restore';
type SessionAction = LifecycleAction | 'edit';

const lifecycleActions = (
    session: Recording,
): Array<{ value: SessionAction; label: string }> => {
    const actions: Array<{ value: SessionAction; label: string }> = [
        { value: 'edit', label: 'Edit session' },
    ];

    if (session.is_archived) {
        return [...actions, { value: 'restore', label: 'Restore' }];
    }

    return [
        ...actions,
        {
            value: session.is_published ? 'unpublish' : 'publish',
            label: session.is_published ? 'Unpublish' : 'Publish',
        },
        { value: 'archive', label: 'Archive' },
    ];
};

export default function AdminClassroom({
    sessions,
    seasons,
    filters,
}: {
    sessions: Recording[];
    seasons: string[];
    filters: ClassroomFilterValues;
}) {
    const [sessionDialog, setSessionDialog] = useState<{
        session?: EditableSession;
        trigger: HTMLElement | null;
    } | null>(null);
    const [selectedAction, setSelectedAction] = useState<{
        sessionId: number;
        action: LifecycleAction;
    } | null>(null);
    const lifecycleForm = useForm({});
    const hasFilters =
        filters.search.trim() !== '' ||
        filters.season !== '' ||
        filters.date_from !== null ||
        filters.date_to !== null;

    const changeLifecycle = (session: Recording, action: LifecycleAction) => {
        if (
            action === 'archive' &&
            !window.confirm(
                `Archive "${session.title}"? Participants will no longer see it.`,
            )
        ) {
            setSelectedAction(null);

            return;
        }

        const lifecycleUrls = {
            publish,
            unpublish,
            archive,
            restore,
        };

        lifecycleForm.patch(
            lifecycleUrls[action].url(session.id, {
                query: { return_to: 'classroom' },
            }),
            {
                preserveScroll: true,
                preserveState: false,
                onFinish: () => setSelectedAction(null),
            },
        );
    };

    return (
        <>
            <Head title="Classroom recordings" />
            <div className="flex flex-1 flex-col gap-8 p-4 md:p-8">
                <div className="flex flex-col gap-2">
                    <Badge className="w-fit" variant="secondary">
                        Administrator classroom
                    </Badge>
                    <h1 className="text-3xl font-semibold tracking-tight md:text-4xl">
                        All session recordings
                    </h1>
                    <p className="max-w-2xl text-base leading-7 text-muted-foreground">
                        Review every recording in the classroom, including draft
                        and archived sessions, and manage its publication state.
                    </p>
                    <ClassroomFilters
                        action={classroom.url()}
                        seasons={seasons}
                        filters={filters}
                    />
                </div>

                <Card>
                    <CardHeader className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div className="flex flex-col gap-1.5">
                            <CardTitle>Recording library</CardTitle>
                            <CardDescription>
                                {sessions.length === 0
                                    ? 'No sessions have been added yet.'
                                    : `${sessions.length} session${sessions.length === 1 ? '' : 's'} in the classroom.`}
                            </CardDescription>
                        </div>
                        <div className="flex w-full items-center justify-between gap-3 sm:w-auto">
                            <Button
                                type="button"
                                className="w-full sm:w-auto"
                                aria-haspopup="dialog"
                                onClick={(event) =>
                                    setSessionDialog({
                                        trigger: event.currentTarget,
                                    })
                                }
                            >
                                <Plus data-icon="inline-start" />
                                Add Session
                            </Button>
                            <LibraryBig className="size-5 shrink-0 text-muted-foreground" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        {sessions.length === 0 ? (
                            <div className="flex flex-col items-center gap-3 rounded-xl border border-dashed p-8 text-center">
                                <LibraryBig className="size-6 text-muted-foreground" />
                                <p className="font-medium">
                                    {hasFilters
                                        ? 'No recordings match these filters'
                                        : 'No recordings yet'}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    {hasFilters
                                        ? 'Try a broader search or clear the filters.'
                                        : 'Publish a session from the admin area to add the first recording.'}
                                </p>
                            </div>
                        ) : (
                            <div className="flex flex-col gap-3">
                                {sessions.map((session) => (
                                    <div
                                        key={session.id}
                                        className="group flex flex-col gap-4 rounded-xl border p-4 sm:flex-row sm:items-center sm:gap-5"
                                    >
                                        <SessionThumbnail
                                            thumbnailUrl={
                                                session.video_thumbnail_url
                                            }
                                            alt={`${session.title} thumbnail`}
                                        />
                                        <div className="min-w-0 flex-1">
                                            <div className="flex flex-wrap items-center gap-2">
                                                <h2 className="font-medium">
                                                    <Link
                                                        href={showSession(
                                                            session.id,
                                                        )}
                                                        className="hover:underline"
                                                    >
                                                        {session.title}
                                                    </Link>
                                                </h2>
                                                <Badge
                                                    variant={
                                                        session.is_archived
                                                            ? 'destructive'
                                                            : session.is_published
                                                              ? 'default'
                                                              : 'outline'
                                                    }
                                                >
                                                    {session.is_archived
                                                        ? 'Archived'
                                                        : session.is_published
                                                          ? 'Published'
                                                          : 'Draft'}
                                                </Badge>
                                            </div>
                                            <div className="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted-foreground">
                                                <span>
                                                    {session.season ??
                                                        'Season not set'}
                                                </span>
                                                <span className="inline-flex items-center gap-1">
                                                    <CalendarDays className="size-3.5" />
                                                    {session.session_date ??
                                                        'Date not set'}
                                                </span>
                                                <span>
                                                    {session.resources_count}{' '}
                                                    protected resource
                                                    {session.resources_count ===
                                                    1
                                                        ? ''
                                                        : 's'}
                                                </span>
                                            </div>
                                        </div>
                                        <Select
                                            value={
                                                selectedAction?.sessionId ===
                                                session.id
                                                    ? selectedAction.action
                                                    : ''
                                            }
                                            onValueChange={(value) => {
                                                const action =
                                                    value as SessionAction;

                                                if (action === 'edit') {
                                                    setSessionDialog({
                                                        session,
                                                        trigger:
                                                            document.getElementById(
                                                                `session-actions-${session.id}`,
                                                            ),
                                                    });

                                                    return;
                                                }

                                                setSelectedAction({
                                                    sessionId: session.id,
                                                    action,
                                                });
                                                changeLifecycle(
                                                    session,
                                                    action,
                                                );
                                            }}
                                        >
                                            <SelectTrigger
                                                id={`session-actions-${session.id}`}
                                                className="w-full sm:w-[11rem]"
                                                aria-label={`Actions for ${session.title}`}
                                                disabled={
                                                    lifecycleForm.processing
                                                }
                                            >
                                                <SelectValue placeholder="Session actions" />
                                            </SelectTrigger>
                                            <SelectContent align="end">
                                                {lifecycleActions(session).map(
                                                    (option) => (
                                                        <SelectItem
                                                            key={option.value}
                                                            value={option.value}
                                                        >
                                                            {option.label}
                                                        </SelectItem>
                                                    ),
                                                )}
                                            </SelectContent>
                                        </Select>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>

                {sessionDialog && (
                    <SessionFormDialog
                        session={sessionDialog.session}
                        submissionUrl={
                            sessionDialog.session
                                ? update.url(sessionDialog.session.id, {
                                      query: {
                                          ...filters,
                                          return_to: 'classroom',
                                      },
                                  })
                                : store.url({
                                      query: { return_to: 'classroom' },
                                  })
                        }
                        restoreFocusTo={sessionDialog.trigger}
                        onClose={() => setSessionDialog(null)}
                    />
                )}
            </div>
        </>
    );
}

AdminClassroom.layout = {
    breadcrumbs: [
        {
            title: 'Home',
            href: dashboard(),
        },
        {
            title: 'Classroom recordings',
            href: classroom(),
        },
    ],
};
