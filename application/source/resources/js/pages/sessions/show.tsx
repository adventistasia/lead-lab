import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft, Download, FileText, Pencil, Play } from 'lucide-react';
import { useState } from 'react';
import { SessionFormDialog } from '@/components/session-form-dialog';
import { SessionQna } from '@/components/session-q-and-a';
import type { SessionQuestion } from '@/components/session-q-and-a';
import { SessionReflection } from '@/components/session-reflection';
import type { SessionReflectionEntry } from '@/components/session-reflection';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { YouTubePlayer } from '@/components/youtube-player';
import { dashboard } from '@/routes';
import { index as adminClassroom } from '@/routes/admin/classroom';
import { update } from '@/routes/admin/sessions';
import { index as classroom } from '@/routes/classroom';

type SessionResource = {
    id: number;
    title: string;
    size: number | null;
    download_url: string;
};

type Session = {
    id: number;
    title: string;
    season: string;
    session_date: string;
    description: string;
    video_embed_url: string | null;
    edit_fields?: {
        session_date: string | null;
        video_url: string;
    };
    initial_tab: 'materials' | 'q-and-a' | 'reflection';
    resources: SessionResource[];
    questions: SessionQuestion[];
    reflections: SessionReflectionEntry[];
};

export default function SessionShow({ session }: { session: Session }) {
    const { auth } = usePage().props;
    const [editTrigger, setEditTrigger] = useState<HTMLButtonElement | null>(
        null,
    );
    const classroomHref =
        auth.user.role === 'admin' ? adminClassroom() : classroom();

    return (
        <>
            <Head title={session.title} />
            <div className="flex min-w-0 flex-1 flex-col gap-8 p-4 md:p-8">
                <Button asChild variant="ghost" className="w-fit">
                    <Link href={classroomHref}>
                        <ArrowLeft data-icon="inline-start" />
                        Back to classroom
                    </Link>
                </Button>

                <div className="flex flex-col gap-3">
                    <div className="flex flex-wrap items-center gap-2">
                        <Badge variant="secondary">{session.season}</Badge>
                        <Badge variant="outline">{session.session_date}</Badge>
                    </div>
                    <div className="flex flex-wrap items-center gap-x-4 gap-y-2">
                        <h1 className="max-w-3xl text-3xl font-semibold tracking-tight md:text-4xl">
                            {session.title}
                        </h1>
                        {session.edit_fields && (
                            <Button
                                type="button"
                                variant="outline"
                                aria-haspopup="dialog"
                                onClick={(event) =>
                                    setEditTrigger(event.currentTarget)
                                }
                            >
                                <Pencil data-icon="inline-start" />
                                Edit session
                            </Button>
                        )}
                    </div>
                    <p className="max-w-2xl text-base leading-8 text-muted-foreground">
                        {session.description}
                    </p>
                </div>

                <div className="grid min-w-0 gap-6 xl:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)]">
                    <Card className="min-w-0 overflow-hidden">
                        <CardHeader>
                            <CardTitle>Session recording</CardTitle>
                            <CardDescription>
                                Playback is available to active Lead Hub
                                participants.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            {session.video_embed_url ? (
                                <YouTubePlayer
                                    key={`${session.id}-${session.video_embed_url}`}
                                    embedUrl={session.video_embed_url}
                                    title={session.title}
                                />
                            ) : (
                                <div className="flex aspect-video flex-col items-center justify-center gap-3 rounded-xl bg-muted text-center">
                                    <Play className="size-6 text-muted-foreground" />
                                    <p className="text-sm text-muted-foreground">
                                        No recording has been attached yet.
                                    </p>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card className="min-w-0">
                        <CardHeader>
                            <CardTitle>
                                Session resources and discussion
                            </CardTitle>
                            <CardDescription>
                                Review protected materials or continue the
                                conversation for this session.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Tabs
                                defaultValue={session.initial_tab}
                                className="min-w-0 gap-4"
                            >
                                <TabsList className="grid min-h-9 w-full grid-cols-[minmax(min(9rem,45%),1fr)_repeat(2,minmax(min-content,1fr))] *:h-auto *:self-stretch group-data-[orientation=horizontal]/tabs:h-auto">
                                    <TabsTrigger
                                        value="materials"
                                        className="whitespace-normal"
                                    >
                                        Session Materials
                                    </TabsTrigger>
                                    <TabsTrigger value="q-and-a">
                                        Q&amp;A
                                    </TabsTrigger>
                                    <TabsTrigger value="reflection">
                                        Reflection
                                    </TabsTrigger>
                                </TabsList>
                                <TabsContent
                                    value="materials"
                                    className="flex min-w-0 flex-col gap-3"
                                >
                                    {session.resources.length === 0 ? (
                                        <p className="text-sm text-muted-foreground">
                                            No materials attached.
                                        </p>
                                    ) : (
                                        session.resources.map((resource) => (
                                            <div
                                                key={resource.id}
                                                className="flex min-w-0 items-center gap-3 rounded-lg border p-3"
                                            >
                                                <FileText className="size-5 shrink-0 text-muted-foreground" />
                                                <div className="flex min-w-0 flex-1 flex-col gap-1">
                                                    <p className="truncate text-sm font-medium">
                                                        {resource.title}
                                                    </p>
                                                    <p className="text-xs text-muted-foreground">
                                                        {resource.size
                                                            ? `${Math.ceil(resource.size / 1024)} KB`
                                                            : 'Protected resource'}
                                                    </p>
                                                </div>
                                                <Button
                                                    asChild
                                                    size="icon"
                                                    variant="outline"
                                                    className="shrink-0"
                                                >
                                                    <a
                                                        href={
                                                            resource.download_url
                                                        }
                                                        aria-label={`Download ${resource.title}`}
                                                    >
                                                        <Download data-icon="inline-start" />
                                                    </a>
                                                </Button>
                                            </div>
                                        ))
                                    )}
                                </TabsContent>
                                <TabsContent
                                    value="q-and-a"
                                    className="min-w-0"
                                >
                                    <SessionQna
                                        sessionId={session.id}
                                        questions={session.questions}
                                    />
                                </TabsContent>
                                <TabsContent
                                    value="reflection"
                                    className="min-w-0"
                                >
                                    <SessionReflection
                                        sessionId={session.id}
                                        reflections={session.reflections}
                                    />
                                </TabsContent>
                            </Tabs>
                        </CardContent>
                    </Card>
                </div>
                {editTrigger && session.edit_fields && (
                    <SessionFormDialog
                        session={{ ...session, ...session.edit_fields }}
                        submissionUrl={update.url(session.id, {
                            query: {
                                return_to: 'session',
                                tab:
                                    session.initial_tab !== 'materials'
                                        ? session.initial_tab
                                        : undefined,
                            },
                        })}
                        restoreFocusTo={editTrigger}
                        onClose={() => setEditTrigger(null)}
                    />
                )}
            </div>
        </>
    );
}

SessionShow.layout = {
    breadcrumbs: [
        {
            title: 'Home',
            href: dashboard(),
        },
        {
            title: 'Session',
            href: '#',
        },
    ],
};
