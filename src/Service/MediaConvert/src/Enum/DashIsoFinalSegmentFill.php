<?php

namespace AsyncAws\MediaConvert\Enum;

/**
 * Specify what MediaConvert does when your input ends partway through a segment, so that the final segment of each
 * output in this output group would be shorter than the others. To write the final segment even when it is shorter:
 * Keep the default value, Disabled. To make every segment the same length: Choose Black. MediaConvert completes the
 * final segment of each output in this output group with black video, so every segment has the full segment length and
 * your outputs can be longer than your input by up to one segment length. To also complete the audio with silence, set
 * Audio duration to Match video duration for your audio outputs. Captions end where your input ends. If your input is
 * shorter than one segment, MediaConvert writes one full segment. When your input ends exactly at the end of a segment,
 * MediaConvert doesn't add a segment. To make every segment the same length with a still picture: Choose Last frame.
 * MediaConvert completes the final segment of each output in this output group by repeating the last picture of your
 * input, so every segment has the full segment length and your outputs can be longer than your input by up to one
 * segment length. To also complete the audio with silence, set Audio duration to Match video duration for your audio
 * outputs. Captions end where your input ends. If your input is shorter than one segment, MediaConvert writes one full
 * segment. When your input ends exactly at the end of a segment, MediaConvert doesn't add a segment. Black and Last
 * frame have the following requirements: - Segment length control: Choose Exact. - Segment control: Choose Segmented
 * files. - Minimum final segment length: Leave blank. - Segment length: MediaConvert rounds your segment length up to a
 * whole number of fragments. - Video outputs: Include at least one video output. Use AVC (H.264) or HEVC (H.265) for
 * every video output. Video passthrough and Dolby Vision aren't supported. - GOP structure: For every video output, set
 * GOP mode control to Specified frames or Specified seconds, and choose a GOP size that divides evenly into your
 * fragment length. Set Closed GOP cadence to 1. Set Scene change detection to Disabled. - Frame rates: Choose output
 * frame rates that give the same segment duration, such as 30 and 15, or 25 and 50. 29.97 and 59.94 give the same
 * segment duration only when your fragment length is 16 seconds or less. - Captions: Sidecar caption outputs aren't
 * supported. Embedded and burn-in captions are supported. - Several inputs: MediaConvert completes the final segment
 * after the last input ends. Your inputs play as they do without Final segment fill. - Output groups: You can choose a
 * different value for Final segment fill in each output group of your job. Output groups that keep the default value,
 * Disabled, are not changed. - Accelerated transcoding isn't supported. Automated ABR isn't supported.
 */
final class DashIsoFinalSegmentFill
{
    public const BLACK = 'BLACK';
    public const DISABLED = 'DISABLED';
    public const LAST_FRAME = 'LAST_FRAME';
    public const UNKNOWN_TO_SDK = 'UNKNOWN_TO_SDK';

    /**
     * @psalm-assert-if-true self::* $value
     */
    public static function exists(string $value): bool
    {
        return isset([
            self::BLACK => true,
            self::DISABLED => true,
            self::LAST_FRAME => true,
        ][$value]);
    }
}
